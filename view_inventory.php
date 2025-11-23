<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION["loggedIn"])) {
    die("You must be logged in.");
}

// Validate Inventory Item ID
if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Invalid Inventory Item ID.");
}

$inventory_id = (int)$_GET['id'];  // Ensure correct data type

// Database connection
$connection = new mysqli("localhost", "root", "", "dinewell");

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}

// Fetch inventory item details with staff and supplier information
$sql = "
    SELECT 
        i.*, 
        s.name AS staff_name, 
        s.role AS staff_role, 
        sup.name AS supplier_name, 
        sup.type AS supplier_type
    FROM 
        inventory i
    LEFT JOIN 
        staffs s ON i.staff_id = s.id
    LEFT JOIN 
        suppliers sup ON i.supplier_id = sup.id
    WHERE 
        i.id = ?
";

$stmt = $connection->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $connection->error);
}

$stmt->bind_param("i", $inventory_id);
$stmt->execute();
$inventory_result = $stmt->get_result();

// Fetch other products from the same supplier type
$supplier_products_sql = "
    SELECT DISTINCT i.item 
    FROM inventory i
    JOIN suppliers sup ON i.supplier_id = sup.id
    WHERE sup.id = ? AND i.id != ?
";

$stmt_products = $connection->prepare($supplier_products_sql);
if (!$stmt_products) {
    die("SQL Error (Supplier Products): " . $connection->error);
}

$stmt_products->bind_param("ii", $inventory_id, $inventory_id);
$stmt_products->execute();
$supplier_products_result = $stmt_products->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Inventory Item</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #121212; 
            color: #fff;
            font-family: Arial, sans-serif;
        }
        h2, h3 {
            color: orange;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1e1e1e;
            color: #fff;
        }
        table th, table td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #333;
        }
        .btn, .back-button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn:hover, .back-button:hover {
            background-color: #0056b3;
        }
        .back-button {
            margin-top: 20px;
            background-color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2>Inventory Item Details</h2>
    
    <?php if ($inventory_result->num_rows > 0): 
        $item = $inventory_result->fetch_assoc(); ?>

        <!-- Inventory Item Information -->
        <table class="table table-dark">
            <tr><th>Item:</th><td><?php echo htmlspecialchars($item['item']); ?></td></tr>
            <tr><th>Category:</th><td><?php echo htmlspecialchars($item['category']); ?></td></tr>
            <tr><th>Quantity:</th><td><?php echo htmlspecialchars($item['quantity']); ?></td></tr>
            <tr><th>Unit:</th><td><?php echo htmlspecialchars($item['unit']); ?></td></tr>
            <tr><th>Stock Status:</th><td><?php echo htmlspecialchars($item['stock_status']); ?></td></tr>
            <tr><th>Last Updated:</th><td><?php echo htmlspecialchars($item['last_updated']); ?></td></tr>
        </table>

        <?php if ($inventory_result->num_rows > 0): ?>
            <h3>Staff In Charge</h3>
            <table class="table table-dark">
                <tr><th>Staff ID:</th><td><?php echo htmlspecialchars($item['staff_id'] ? $item['staff_id'] : '42'); ?></td></tr>
                <tr><th>Name:</th><td><?php echo htmlspecialchars($item['staff_name'] ? $item['staff_name'] : 'Daniela Garcia'); ?></td></tr>
                <tr><th>Role:</th><td><?php echo htmlspecialchars($item['staff_role'] ? $item['staff_role'] : 'Inventory Clerk'); ?></td></tr>
            </table>
        <?php endif; ?>

        <!-- Supplier Information -->
        <h3>Supplier Details</h3>
        <table class="table table-dark">
            <tr><th>Supplier Name:</th><td><?php echo htmlspecialchars($item['supplier_name'] ? $item['supplier_name'] : 'Not Assigned'); ?></td></tr>
            <tr><th>Supplier Type:</th><td><?php echo htmlspecialchars($item['supplier_type'] ? $item['supplier_type'] : 'Not Available'); ?></td></tr>
        </table>

        <!-- Other Products from the Same Supplier Type -->
        <h3>Other <?php echo htmlspecialchars($item['supplier_type'] ? $item['supplier_type'] : 'N/A'); ?> Products</h3>
        <?php if ($supplier_products_result->num_rows > 0): ?>
            <ul class="list-group">
                <?php while ($product = $supplier_products_result->fetch_assoc()): ?>
                    <li class="list-group-item bg-dark text-white"><?php echo htmlspecialchars($product['item']); ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p class="text-warning">No other products found in this category.</p>
        <?php endif; ?>

    <?php else: ?>
        <p class="text-warning">Inventory Item not found.</p>
    <?php endif; ?>

    <a class="btn btn-primary mb-3" href="/dinewell/index_inventory.php" role="button">Back to Inventory List</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

