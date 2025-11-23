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
    $result = $connection->query("SELECT * FROM menus WHERE id=$id");
    if ($result->num_rows > 0) {
        $menu = $result->fetch_assoc();

        // Insert into deleted_customers
        $items = $connection->real_escape_string($menu['items']);
        $category = $connection->real_escape_string($menu['category']);
        $price = $connection->real_escape_string($menu['price']);
        $availability = $connection->real_escape_string($menu['availability']);
        $preparation_time = $connection->real_escape_string($menu['preparation_time']);


        $sql = "INSERT INTO deleted_menus (id, items, category, price, availability, preparation_time) 
                VALUES ($id, '$items', '$category', '$price', '$availability', '$preparation_time')";
        $connection->query($sql);

        // Delete from customers
        $connection->query("DELETE FROM menus WHERE id=$id");
    }

    $connection->close();
}

header("location: /dinewell/index_menu.php");
exit;
?>