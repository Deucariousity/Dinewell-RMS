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
    $result = $connection->query("SELECT * FROM customers WHERE id=$id");
    if ($result->num_rows > 0) {
        $customer = $result->fetch_assoc();

        // Insert into deleted_customers
        $name = $connection->real_escape_string($customer['name']);
        $email = $connection->real_escape_string($customer['email']);
        $phone = $connection->real_escape_string($customer['phone']);
        $address = $connection->real_escape_string($customer['address']);
        $type = $connection->real_escape_string($customer['type']);


        $sql = "INSERT INTO deleted_customers (customer_id, name, email, phone, address, type) 
                VALUES ($id, '$name', '$email', '$phone', '$address', '$type')";
        $connection->query($sql);

        // Delete from customers
        $connection->query("DELETE FROM customers WHERE id=$id");
    }
    $connection->close();
}
header("location: /dinewell/index_customer.php");
exit;
?>