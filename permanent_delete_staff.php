<?php
// permanent_delete_customer.php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "dinewell";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Check if customer ID is set
if (isset($_GET['id'])) {
    $staffId = $_GET['id'];

    // Permanently delete the customer from the deleted_customers table
    $sql = "DELETE FROM deleted_staffs WHERE id = '$staffId'";

    if ($connection->query($sql) === TRUE) {
        header("Location: /dinewell/deleted_staff.php");
        exit;
    } else {
        echo "Error deleting staff: " . $connection->error;
    }
}
?>
