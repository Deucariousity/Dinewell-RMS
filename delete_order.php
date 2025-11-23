<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

if (isset($_GET["id"])) {
    $id = intval($_GET["id"]);

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "myrestaurant";

    $connection = new mysqli($servername, $username, $password, $database);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Fetch order details
    $result = $connection->query("SELECT * FROM orders WHERE id=$id");
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();

        // Insert into deleted_orders
        $customer_name = $connection->real_escape_string($order['customers_name']);
        $quantity = intval($order['quantity']);
        $total_amount = floatval($order['total_amount']);
        $menus_id = intval($order['menus_id']);
        $menus_item = $connection->real_escape_string($order['menus_item']);
        $date = $connection->real_escape_string($order['date']);
        $status = $connection->real_escape_string($order['status']);
        $staffs_id = intval($order['staffs_id']);
        $staffs_name = $connection->real_escape_string($order['staffs_name']);
        $payment_id = intval($order['payment_id']);
        $customer_id = intval($order['customer_id']);

        $sql = "INSERT INTO deleted_orders (order_id, customers_name, quantity, total_amount, menus_id, menus_item, date, status, staffs_id, staffs_name, payment_id, customer_id) 
                VALUES ($id, '$customer_name', $quantity, $total_amount, $menus_id, '$menus_item', '$date', '$status', $staffs_id, '$staffs_name', $payment_id, $customer_id)";
        $connection->query($sql);

        // Delete from orders
        $connection->query("DELETE FROM orders WHERE id=$id");
    }
    $connection->close();
}
header("Location: /dinewell/index_order.php");
exit;
?>