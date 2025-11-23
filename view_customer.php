<?php
session_start();

if (!isset($_SESSION["loggedIn"])) {
    die("You must be logged in.");
}

// Validate Customer ID
if (!isset($_GET['id'])) {
    die("Customer ID not provided.");
}

$customer_id = (int)$_GET['id'];  // Ensure correct data type

// Database connection
$connection = new mysqli("localhost", "root", "", "dinewell");

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}

// Fetch customer details
$sql = "SELECT * FROM customers WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer_result = $stmt->get_result();
$customer = $customer_result->fetch_assoc();

// Fetch customer orders with payment details
$sql_orders = "
    SELECT 
        o.id AS order_id,
        m.items AS menu_item,
        o.date AS order_date,
        o.total_amount,
        p.payment_method,
        p.amount_paid,
        s.name AS staff_name
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN menus m ON o.menus_id = m.id
    LEFT JOIN payment p ON o.id = p.order_id
    JOIN staffs s ON o.staffs_id = s.id
    WHERE c.id = ?
    ORDER BY o.date DESC";

$stmt_orders = $connection->prepare($sql_orders);
$stmt_orders->bind_param("i", $customer_id);
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Customer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        /* Shared Styles for Consistent Look */
        body {
            background-color: #121212; /* Dark background */
            color: #fff; /* White text for readability */
            font-family: Arial, sans-serif;
        }

        /* Section Headers */
        h1, h2 {
            color: orange; /* Match "Customer Management" header */
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1e1e1e; /* Dark table background */
            color: #fff; /* White text */
        }

        table th, table td {
            border: 1px solid #333; /* Subtle borders */
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #333; /* Slightly darker for headers */
            color: #fff;
        }

        /* Buttons */
        button, .back-button {
            background-color: #007bff; /* Match 'Edit' button color */
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover, .back-button:hover {
            background-color: #0056b3; /* Darker blue for hover */
        }

        .back-button {
            margin-top: 20px;
            background-color: #6c757d; /* Neutral color for 'Back to Customer List' */
        }

        /* Links */
        a {
            color: #fff;
            text-decoration: none;
        }

        a:hover {
            color: orange; /* Highlight on hover */
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>Customer Details</h2>
    <?php if ($customer): ?>
        <!-- Customer Information Table -->
        <table class="table table-dark">
            <tr><th>Name:</th><td><?php echo htmlspecialchars($customer['name']); ?></td></tr>
            <tr><th>Email:</th><td><?php echo htmlspecialchars($customer['email']); ?></td></tr>
            <tr><th>Phone:</th><td><?php echo htmlspecialchars($customer['phone']); ?></td></tr>
            <tr><th>Address:</th><td><?php echo htmlspecialchars($customer['address']); ?></td></tr>
            <tr><th>Type:</th><td><?php echo htmlspecialchars($customer['type']); ?></td></tr>
        </table>

        <!-- Orders Table -->
        <h3>Order History</h3>
        <?php if ($orders_result->num_rows > 0): ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Item</th>
                        <th>Order Date</th>
                        <th>Total Amount</th>
                        <th>Payment Method</th>
                        <th>Amount Paid</th>
                        <th>Staff In Charge</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['menu_item']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                            <td><?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo htmlspecialchars($order['payment_method'] ?? 'Not Paid'); ?></td>
                            <td><?php echo $order['amount_paid'] ? number_format($order['amount_paid'], 2) : 'N/A'; ?></td>
                            <td><?php echo htmlspecialchars($order['staff_name']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-warning">No orders found for this customer.</p>
        <?php endif; ?>

        <a class="btn btn-primary mb-3" href="/dinewell/index_customer.php" role="button">Back to Customer List</a>
    <?php else: ?>
        <p class="text-warning">Customer not found.</p>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>