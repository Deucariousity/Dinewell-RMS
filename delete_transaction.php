<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /myrestaurant/login.php");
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
$database = "myrestaurant";

$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Sanitize and retrieve the ID
$id = $connection->real_escape_string($_GET['id']);

// Perform the deletion query
$sql = "DELETE FROM payment WHERE id = '$id'";

if ($connection->query($sql) === TRUE) {
    header("Location: /myrestaurant/index_transaction.php?message=Transaction Deleted Successfully");
    exit;
} else {
    echo "Error deleting record: " . $connection->error;
}

// Close the connection
$connection->close();
?>
