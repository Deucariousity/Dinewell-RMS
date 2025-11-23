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
    $menuId = $_GET['id'];

    // Fetch deleted customer from deleted_customers table
    $sql = "SELECT * FROM deleted_menus WHERE id = '$menuId'";
    $result = $connection->query($sql);

    if ($result->num_rows > 0) {
        // Get the customer data
        $menu = $result->fetch_assoc();
    
        // Check if the customer already exists in the customers table
        $checkSql = "SELECT id FROM menus WHERE items = '{$menu['items']}'";
        $checkResult = $connection->query($checkSql);
    
        if ($checkResult->num_rows > 0) {
            echo "Menu item already exists.";
        } else {
            // Insert customer data into the customers table
            $restoreSql = "INSERT INTO menus (items, category, price, availability, preparation_time)
                           VALUES ('{$menu['items']}', '{$menu['category']}', '{$menu['price']}', '{$menu['availability']}', '{$menu['preparation_time']}')";
    
            if ($connection->query($restoreSql) === TRUE) {
                // After restoring, delete the customer from deleted_customers table
                $deleteSql = "DELETE FROM deleted_menus WHERE id = '$menuId'";
                $connection->query($deleteSql);
    
                header("Location: /dinewell/deleted_menu.php");
                exit;
            } else {
                echo "Error restoring menu item: " . $connection->error;
            }
        }
    } else {
        echo "Menu item not found in deleted list.";
    }
    
}
?>