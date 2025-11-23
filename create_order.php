<?php
session_start();

if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "myrestaurant";
$connection = new mysqli($servername, $username, $password, $database);

$menus_id = $customer_id = $staffs_id = $quantity = $total_amount = $status = $payment_method = $payment_status = "";
$errorMessage = $successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate inputs
    $menus_id = $_POST["menus_id"];
    $customer_id = $_POST["customer_id"];
    $staffs_id = $_POST["staffs_id"];
    $quantity = $_POST["quantity"];
    $status = $_POST["status"];
    $payment_method = $_POST["payment_method"];
    $payment_status = $_POST["payment_status"];

    try {
        // Validate that all required fields are filled
        if (empty($menus_id) || empty($customer_id) || empty($staffs_id) || 
            empty($quantity) || empty($status) || empty($payment_method) || empty($payment_status)) {
            throw new Exception("All fields are required.");
        }

        // Fetch menu price to calculate total amount
        $price_query = "SELECT price FROM menus WHERE id = ?";
        $stmt = $connection->prepare($price_query);
        $stmt->bind_param("i", $menus_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            throw new Exception("Invalid menu selected.");
        }

        $menu_row = $result->fetch_assoc();
        $total_amount = $menu_row['price'] * $quantity;

        // Insert order
        $insert_stmt = $connection->prepare("INSERT INTO orders 
            (menus_id, customer_id, staffs_id, quantity, total_amount, status) 
            VALUES (?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("iiiids", $menus_id, $customer_id, $staffs_id, $quantity, $total_amount, $status);

        if ($insert_stmt->execute()) {
            $order_id = $connection->insert_id;

            // Insert corresponding payment
            $payment_sql = "INSERT INTO payment (order_id, amount_paid, payment_method, payment_status, payment_date) 
                            VALUES (?, ?, ?, ?, NOW())";
            $payment_stmt = $connection->prepare($payment_sql);
            $payment_stmt->bind_param("idss", $order_id, $total_amount, $payment_method, $payment_status);

            if ($payment_stmt->execute()) {
                $successMessage = "Order and payment added successfully.";
                header("location: /dinewell/index_order.php");
                exit;
            } else {
                throw new Exception("Order added, but payment insertion failed: " . $payment_stmt->error);
            }
        } else {
            throw new Exception("Error inserting order: " . $insert_stmt->error);
        }
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Order</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('https://images.pexels.com/photos/11843388/pexels-photo-11843388.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
            background-size: cover;
            background-color: #222;
            color: #fff;
        }
        .container {
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: auto;
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        h2 {
            color: orange;
        }
        .form-control {
            background-color: #444;
            color: #fff;
            border: none;
        }
        .form-control:focus {
            background-color: #555;
            color: #fff;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-outline-primary {
            border: 1px solid #007bff;
            color: #007bff;
        }
        .btn-outline-primary:hover {
            background-color: #007bff;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>New Order</h2>
    <?php
    if (!empty($errorMessage)) {
        echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
    ?>
    <form method="post">
        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Menu</label>
            <div class="col-sm-9">
                <select class="form-select" name="menus_id" id="menuSelect" required>
                    <option value="">Select Menu</option>
                    <?php
                    $menu_query = "SELECT id, items, price FROM menus";
                    $menu_result = $connection->query($menu_query);
                    while ($menu_row = $menu_result->fetch_assoc()) {
                        echo "<option value='{$menu_row['id']}' data-price='{$menu_row['price']}'>{$menu_row['items']} - ${$menu_row['price']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Customer</label>
            <div class="col-sm-9">
                <select class="form-select" name="customer_id" required>
                    <option value="">Select Customer</option>
                    <?php
                    $customer_query = "SELECT id, name FROM customers";
                    $customer_result = $connection->query($customer_query);
                    while ($customer_row = $customer_result->fetch_assoc()) {
                        echo "<option value='{$customer_row['id']}'>{$customer_row['name']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Staff</label>
            <div class="col-sm-9">
                <select class="form-select" name="staffs_id" required>
                    <option value="">Select Staff</option>
                    <?php
                    $staff_query = "SELECT id, name FROM staffs WHERE role = 'Cashier'";
                    $staff_result = $connection->query($staff_query);
                    while ($staff_row = $staff_result->fetch_assoc()) {
                        echo "<option value='{$staff_row['id']}'>{$staff_row['name']}</option>";
                    }
                    ?>

                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Quantity</label>
            <div class="col-sm-9">
                <input type="number" class="form-control" name="quantity" id="quantityInput" min="1" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Total Amount</label>
            <div class="col-sm-9">
                <input type="number" step="0.01" class="form-control" name="total_amount" id="totalAmountInput" readonly>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Status</label>
            <div class="col-sm-9">
                <select class="form-select" name="status" required>
                    <option value="Pending">Pending</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="paymentMethod" class="col-sm-3 col-form-label">Payment Method</label>
            <div class="col-sm-9">
                <select class="form-select" name="payment_method" required>
                    <option value="">Select Payment Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="paymentStatus" class="col-sm-3 col-form-label">Payment Status</label>
            <div class="col-sm-9">
                <select class="form-select" name="payment_status" required>
                    <option value="">Select Payment Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Not Paid">Not Paid</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-outline-primary" href="/dinewell/index_order.php">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuSelect = document.getElementById('menuSelect');
            const quantityInput = document.getElementById('quantityInput');
            const totalAmountInput = document.getElementById('totalAmountInput');

            // Function to calculate total amount
            function calculateTotalAmount() {
                const selectedOption = menuSelect.options[menuSelect.selectedIndex];
                const price = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) : 0;
                const quantity = parseInt(quantityInput.value) || 0;
                
                const totalAmount = price * quantity;
                totalAmountInput.value = totalAmount.toFixed(2);
            }

            // Add event listeners
            menuSelect.addEventListener('change', calculateTotalAmount);
            quantityInput.addEventListener('input', calculateTotalAmount);
        });
    </script>
</body>
</html>
