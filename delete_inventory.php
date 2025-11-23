<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "myrestaurant";

    $connection = new mysqli($servername, $username, $password, $database);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Fetch customer details
    $result = $connection->query("SELECT * FROM inventory WHERE id=$id");
    if ($result->num_rows > 0) {
        $inventory = $result->fetch_assoc();

        // Insert into deleted_customers
        $item = $connection->real_escape_string($inventory['item']);
        $category = $connection->real_escape_string($inventory['category']);
        $quantity = $connection->real_escape_string($inventory['quantity']);
        $unit = $connection->real_escape_string($inventory['unit']);
        $stock_status = $connection->real_escape_string($inventory['stock_status']);
        $last_updated = $connection->real_escape_string($inventory['last_updated']);


        $sql = "INSERT INTO deleted_inventory (id, item, category, quantity, unit, stock_status, last_updated) 
                VALUES ($id, '$item', '$category', '$quantity', '$unit', '$stock_status', '$last_updated')";
        $connection->query($sql);

        // Delete from customers
        $connection->query("DELETE FROM inventory WHERE id=$id");
    }

    $connection->close();
}

header("location: /dinewell/index_inventory.php");
exit;
?>