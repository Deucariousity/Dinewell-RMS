<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /myrestaurant/login.php");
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
    $result = $connection->query("SELECT * FROM suppliers WHERE id=$id");
    if ($result->num_rows > 0) {
        $supplier = $result->fetch_assoc();

        // Insert into deleted_customers
        $name = $connection->real_escape_string($supplier['name']);
        $email = $connection->real_escape_string($supplier['email']);
        $phone = $connection->real_escape_string($supplier['phone']);
        $address = $connection->real_escape_string($supplier['address']);
        $type = $connection->real_escape_string($supplier['type']);


        $sql = "INSERT INTO deleted_suppliers (id, name, email, phone, address, type) 
                VALUES ($id, '$name', '$email', '$phone', '$address', '$type')";
        $connection->query($sql);

        // Delete from customers
        $connection->query("DELETE FROM suppliers WHERE id=$id");
    }

    $connection->close();
}

header("location: /myrestaurant/index_supplier.php");
exit;
?>