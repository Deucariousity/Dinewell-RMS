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
    $customerId = $_GET['id'];

    // Fetch deleted customer from deleted_customers table
    $sql = "SELECT * FROM deleted_customers WHERE id = '$customerId'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        // Get the customer data
        $customer = $result->fetch_assoc();
    
        // Check if the customer already exists in the customers table
        $checkSql = "SELECT id FROM customers WHERE email = '{$customer['email']}'";
        $checkResult = $connection->query($checkSql);
    
        if ($checkResult->num_rows > 0) {
            echo "Customer already exists.";
        } else {
            // Insert customer data into the customers table
            $restoreSql = "INSERT INTO customers (name, email, phone, address, type)
                           VALUES ('{$customer['name']}', '{$customer['email']}', '{$customer['phone']}', '{$customer['address']}', '{$customer['type']}')";
    
            if ($connection->query($restoreSql) === TRUE) {
                // After restoring, delete the customer from deleted_customers table
                $deleteSql = "DELETE FROM deleted_customers WHERE id = '$customerId'";
                $connection->query($deleteSql);
    
                header("Location: /dinewell/deleted_customers.php");
                exit;
            } else {
                echo "Error restoring customer: " . $connection->error;
            }
        }
    } else {
        echo "Customer not found in deleted list.";
    }
    
}
?>
