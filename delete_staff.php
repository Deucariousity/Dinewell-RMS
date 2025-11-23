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

    // Fetch staff details
    $result = $connection->query("SELECT * FROM staffs WHERE id=$id");
    if ($result->num_rows > 0) {
        $staff = $result->fetch_assoc(); // Use $staff here

        // Insert into deleted_staffs
        $name = $connection->real_escape_string($staff['name']);
        $email = $connection->real_escape_string($staff['email']);
        $phone = $connection->real_escape_string($staff['phone']);
        $address = $connection->real_escape_string($staff['address']);
        $role = $connection->real_escape_string($staff['role']);


        $sql = "INSERT INTO deleted_staffs (name, email, phone, address, role) 
                VALUES ('$name', '$email', '$phone', '$address', '$role')";
        $connection->query($sql);

        // Delete from staffs
        $connection->query("DELETE FROM staffs WHERE id=$id");
    }

    $connection->close();
}

header("location: /dinewell/index_staff.php");
exit;
?>