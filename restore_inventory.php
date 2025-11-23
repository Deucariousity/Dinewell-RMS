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
    $inventoryId = $_GET['id'];

    // Fetch deleted inventory item from deleted_inventory table
    $sql = "SELECT * FROM deleted_inventory WHERE id = '$inventoryId'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        // Get the inventory data
        $inventory = $result->fetch_assoc();
    
        // Check if the item already exists in the inventory table
        $checkSql = "SELECT id FROM inventory WHERE item = '{$inventory['items']}'";
        $checkResult = $connection->query($checkSql);
    
        if ($checkResult->num_rows > 0) {
            echo "Inventory item already exists.";
        } else {
            // Insert inventory item into the inventory table
            // Handling type conversion for quantity and last_updated
            $quantity = (int)$inventory['quantity']; // Ensure quantity is an integer
            $stock_status = ($inventory['stock_status'] == 'In Stock' || $inventory['stock_status'] == 'Out of Stock') ? $inventory['stock_status'] : 'In Stock';
            $last_updated = date('Y-m-d', strtotime($inventory['last_updated'])); // Convert to 'YYYY-MM-DD' format
            
            // Insert into inventory table
            $restoreSql = "INSERT INTO inventory (item, category, quantity, unit, stock_status, last_updated)
                           VALUES ('{$inventory['item']}', '{$inventory['category']}', '{$inventory['quantity']}', '{$inventory['unit']}', '$stock_status', '{$inventory['last_updated']}')";
    
            if ($connection->query($restoreSql) === TRUE) {
                // After restoring, delete the inventory item from deleted_inventory table
                $deleteSql = "DELETE FROM deleted_inventory WHERE id = '$inventoryId'";
                $connection->query($deleteSql);
    
                header("Location: /dinewell/deleted_inventory.php");
                exit;
            } else {
                echo "Error restoring inventory item: " . $connection->error;
            }
        }
    } else {
        echo "Inventory item not found in deleted list.";
    }
}
?>