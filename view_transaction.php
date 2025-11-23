view_transaction.php

<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

// Check if an ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid transaction ID.");
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "dinewell";

$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Sanitize and retrieve the ID
$id = $connection->real_escape_string($_GET['id']);

// Perform the query to fetch transaction details
$sql = "SELECT 
            payment.id AS payment_id,
            payment.amount_paid,
            payment.payment_method,
            payment.payment_date,
            orders.id AS order_id,
            customers.id AS customer_id,
            customers.name AS customer_name,
            staffs.id AS staffs_id,
            staffs.name AS staffs_name,
            menus.items AS menus_item, 
            menus.price AS items_price,
            order_items.quantity,
            (menus.price * order_items.quantity) AS item_total
        FROM payment
        LEFT JOIN orders ON payment.order_id = orders.id
        LEFT JOIN customers ON orders.customer_id = customers.id
        LEFT JOIN staffs ON orders.staffs_id = staffs.id
        LEFT JOIN order_items ON orders.id = order_items.order_id
        LEFT JOIN menus ON order_items.menus_id = menus.id
        WHERE payment.id = '$id'";

$result = $connection->query($sql);

// Check if a record was found
if ($result->num_rows === 0) {
    die("Transaction not found.");
}

$totalAmount = 0;
$orderItems = []; // To store all the ordered items
$row = $result->fetch_assoc(); // Fetch the first result row for the transaction details

// Collect ordered items and calculate totals
while ($rowItem = $result->fetch_assoc()) {
    $orderItems[] = [
        'menus_item' => $rowItem['menus_item'],
        'items_price' => $rowItem['items_price'],
        'quantity' => $rowItem['quantity'],
        'item_total' => $rowItem['item_total'],
    ];
    $totalAmount += $rowItem['item_total']; // Accumulate total price for all items
}

// Close the database connection
$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Transaction</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #1a1a1a;
            color: #f7a400;
        }
        .container {
            background: #222;
            padding: 30px;
            border-radius: 8px;
        }
        h2 {
            color: #fff;
        }
        .btn-back {
            background-color: #f5720b;
            color: #000;
            font-weight: bold;
        }
        .btn-back:hover {
            background-color: #ff7f24;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>Transaction Details</h2>
    <table class="table table-dark table-bordered">
        <tbody>
            <tr>
                <th>Payment ID</th>
                <td><?php echo htmlspecialchars($row['payment_id']); ?></td>
            </tr>
            <tr>
                <th>Order ID</th>
                <td><?php echo htmlspecialchars($row['order_id']); ?></td>
            </tr>
            <tr>
                <th>Customer ID</th>
                <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
            </tr>
            <tr>
                <th>Customer Name</th>
                <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            </tr>
            <tr>
                <th>Staff ID</th>
                <td><?php echo htmlspecialchars($row['staffs_id']); ?></td>
            </tr>
            <tr>
                <th>Staff Name</th>
                <td><?php echo htmlspecialchars($row['staffs_name']); ?></td>
            </tr>
            <tr>
                <th>Amount Paid</th>
                <td><?php echo htmlspecialchars($row['amount_paid']); ?></td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
            </tr>
            <tr>
                <th>Payment Date</th>
                <td><?php echo htmlspecialchars($row['payment_date']); ?></td>
            </tr>
        </tbody>
    </table>

    <h3>Ordered Menu Items</h3>
    <table class="table table-dark table-bordered">
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orderItems as $item) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['menus_item']); ?></td>
                    <td><?php echo htmlspecialchars($item['items_price']); ?></td>
                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($item['item_total']); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th colspan="3">Total Amount</th>
                <td><?php echo htmlspecialchars($totalAmount); ?></td>
            </tr>
        </tbody>
    </table>

    <a href="/dinewell/index_transaction.php" class="btn btn-back">Back to Transactions</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>