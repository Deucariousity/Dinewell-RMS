<?php
// restore_customer.php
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

    // Fetch deleted customer from deleted_customers table
    $sql = "SELECT * FROM deleted_staffs WHERE id = '$staffId'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        // Get the customer data
        $staff = $result->fetch_assoc();
    
        // Check if the customer already exists in the customers table
        $checkSql = "SELECT id FROM staffs WHERE email = '{$staff['email']}'";
        $checkResult = $connection->query($checkSql);
    
        if ($checkResult->num_rows > 0) {
            echo "Staff already exists.";
        } else {
            // Insert customer data into the customers table
            $restoreSql = "INSERT INTO staffs (name, email, phone, address, role)
                           VALUES ('{$staff['name']}', '{$staff['email']}', '{$staff['phone']}', '{$staff['address']}', '{$staff['role']}')";
    
            if ($connection->query($restoreSql) === TRUE) {
                // After restoring, delete the customer from deleted_customers table
                $deleteSql = "DELETE FROM deleted_staffs WHERE id = '$staffId'";
                $connection->query($deleteSql);
    
                header("Location: /dinewell/deleted_staff.php");
                exit;
            } else {
                echo "Error restoring staff: " . $connection->error;
            }
        }
    } else {
        echo "Staff not found in deleted list.";
    }
    
}
?>