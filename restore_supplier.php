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
    $supplierId = $_GET['id'];

    // Fetch deleted inventory item from deleted_inventory table
    $sql = "SELECT * FROM deleted_suppliers WHERE id = '$supplierId'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        // Get the inventory data
        $supplier = $result->fetch_assoc();
    
        // Check if the item already exists in the inventory table
        $checkSql = "SELECT id FROM suppliers WHERE email = '{$supplier['email']}'";
        $checkResult = $connection->query($checkSql);
    
        if ($checkResult->num_rows > 0) {
            echo "Supplier already exists.";
        } else {
            // Insert into inventory table
            $restoreSql = "INSERT INTO suppliers (name, email, phone, address, type)
                           VALUES ('{$supplier['name']}', '{$supplier['email']}', '{$supplier['phone']}', '{$supplier['address']}', '{$supplier['type']}')";
    
            if ($connection->query($restoreSql) === TRUE) {
                // After restoring, delete the inventory item from deleted_inventory table
                $deleteSql = "DELETE FROM deleted_suppliers WHERE id = '$supplierId'";
                $connection->query($deleteSql);
    
                header("Location: /dinewell/deleted_supplier.php");
                exit;
            } else {
                echo "Error restoring supplier: " . $connection->error;
            }
        }
    } else {
        echo "Supplier not found in deleted list.";
    }
}
?>