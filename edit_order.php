<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "myrestaurant";

$connection = new mysqli($servername, $username, $password, $database);
if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}

$id = $customer_name = $menu_item = $quantity = $total_amount = $status = $staff_name = "";
$errorMessage = $successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET["id"])) {
        header("location: /dinewell/index_order.php");
        exit;
    }

    $id = (int)$_GET["id"];
    $stmt = $connection->prepare("
    SELECT 
        orders.id, 
        customers.name AS customer_name, 
        menus.items AS menu_item, 
        orders.quantity, 
        orders.total_amount, 
        orders.status, 
        staffs.name AS staff_name
    FROM 
        orders
    JOIN 
        customers ON orders.customer_id = customers.id
    JOIN 
        menus ON orders.menus_id = menus.id
    LEFT JOIN 
        staffs ON orders.staffs_id = staffs.id
    WHERE 
        orders.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("location: /dinewell/index_order.php");
    exit;
}

// Assign values to PHP variables
$customer_name = $row["customer_name"];
$menu_item = $row["menu_item"];
$quantity = $row["quantity"];
$total_amount = $row["total_amount"];
$status = $row["status"];
$staff_name = $row["staff_name"];

} else {
    $id = (int)($_POST["id"] ?? 0);
    $customer_name = trim($_POST["customers_name"] ?? "");
    $menu_item = trim($_POST["menus_item"] ?? "");
    $quantity = (int)($_POST["quantity"] ?? 0);
    $total_amount = (float)($_POST["total_amount"] ?? 0.0);
    $status = trim($_POST["status"] ?? "");
    $staff_name = trim($_POST["staffs_name"] ?? "");

    do {
        if (empty($customer_name) || empty($menu_item) || $quantity <= 0 || $total_amount <= 0 || empty($status) || empty($staff_name)) {
            $errorMessage = "All fields are required and must be valid.";
            break;
        }

        $stmt = $connection->prepare(
            "UPDATE orders SET customers_name = ?, menus_item = ?, quantity = ?, total_amount = ?, status = ?, staffs_name = ? WHERE id = ?"
        );
        $stmt->bind_param("ssidsii", $customer_name, $menu_item, $quantity, $total_amount, $status, $staff_name, $id);

        if (!$stmt->execute()) {
            $errorMessage = "Error updating order: " . $stmt->error;
            break;
        }

        $successMessage = "Order updated successfully.";
        header("location: /dinewell/index_order.php", true, 303);
        exit;
    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Restaurant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: url('https://images.pexels.com/photos/11959769/pexels-photo-11959769.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        .container {
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            position: absolute;
        }
        h2 {
            color: orange;
        }
        .form-control {
            background-color: #444;
            color: #fff;
        }
        .form-control:focus {
            background-color: #555;
        }
        .btn-primary {
            background-color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Order</h2>

        <?php if (!empty($errorMessage)): ?>
            <div class='alert alert-warning alert-dismissable fade show' role='alert'>
                <strong><?= htmlspecialchars($errorMessage) ?></strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="mb-3">
                <label>Customer Name</label>
                <input type="text" class="form-control" name="customers_name" value="<?= htmlspecialchars($customer_name) ?>" required>
            </div>
            <div class="mb-3">
                <label>Menu Item</label>
                <input type="text" class="form-control" name="menus_item" value="<?= htmlspecialchars($menu_item) ?>" required>
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" class="form-control" name="quantity" value="<?= htmlspecialchars($quantity) ?>" min="1" required>
            </div>
            <div class="mb-3">
                <label>Total Amount</label>
                <input type="number" class="form-control" name="total_amount" value="<?= htmlspecialchars($total_amount) ?>" step="0.01" min="0.01" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select class="form-control" name="status" required>
                    <option value="Pending" <?= $status == "Pending" ? "selected" : "" ?>>Pending</option>
                    <option value="Completed" <?= $status == "Completed" ? "selected" : "" ?>>Completed</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Staff Name</label>
                <select class="form-control" name="status" required>
                    <option value="Alice Johnson" <?= $status == "Alice Johnson" ? "selected" : "" ?>>Alice Johnson</option>
                    <option value="Frank Edwards" <?= $status == "Frank Edwards" ? "selected" : "" ?>>Frank Edwards</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
            <a class="btn btn-outline-primary" href="/dinewell/index_order.php" role="button">Cancel</a>
        </form>
    </div>
</body>
</html>