<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header("Location: /dinewell/login.php");
    exit;
}

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "dinewell";
$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
}

// Search and filter logic
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';


// Build the SQL query
$sql = "SELECT * FROM inventory WHERE item LIKE '%$search%'";

if (!empty($category)) {
    $category = $connection->real_escape_string($category);
    $sql .= " AND category = '$category'";
}


// Execute the query
$result = $connection->query($sql);
if (!$result) {
    die("Invalid Query: " . $connection->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DineWell Restaurant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #1a1a1a; /* Black background */
            color: #f7a400; /* Orange text */
        }
        /* Navbar styling */
        .navbar {
            background-color: #000; /* Black background */
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #f5720b; /* Orange color for "My Restaurant" */
        }
        .navbar-brand:hover {
            color: #ff7f24; /* Slightly lighter orange on hover */
        }
        .nav-link {
            color: #fff; /* White color for nav links */
        }
        .nav-link:hover {
            color: #f5720b; /* Orange hover color for links */
        }
        .logout-btn {
            background-color: #f5720b; /* Orange background */
            color: #000; /* Black text for the button */
            font-weight: bold;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background-color: #ff7f24; /* Lighter orange on hover */
            color: #fff; /* White text on hover */
        }
        .container, .deleted-customers-link {
        background-color: transparent !important; 
        border: none !important; 
        padding: 0 !important; 
        }

        tr {
            background-color: transparent !important; 
        }
        th {
        background-color: transparent !important; 
        }
        .deleted-customers-link {
            color: gray; 
            text-decoration: none; 
            font-size: 12px;
            font-weight: bold;
        }

        .deleted-customers-link:hover {
            color: #f5720b; 
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg px-3">
        <a class="navbar-brand" href="#">DineWell Restaurant</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="color: #fff;"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/dinewell/homepage.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_customer.php">Customer</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_order.php">Order</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_transaction.php">Transaction</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_menu.php">Menu</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_staff.php">Staff</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_inventory.php">Inventory</a></li>
            <li class="nav-item"><a class="nav-link" href="/dinewell/index_supplier.php">Supplier</a></li>

                <!-- Logout button -->
                <li class="nav-item">
                    <form method="POST" style="display: inline;">
                        <button type="submit" name="logout" class="logout-btn">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container my-5">
    <h2>Inventory Management</h2>
    <!-- Search and Filter Form -->
    <form method="GET" action="">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by inventory item" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <option value="Fruits" <?php echo ($category === 'Fruits') ? 'selected' : ''; ?>>Fruits</option>
                    <option value="Vegetables" <?php echo ($category === 'Vegetables') ? 'selected' : ''; ?>>Vegetables</option>
                    <option value="Meat & Poultry" <?php echo ($category === 'Meat & Poultry') ? 'selected' : ''; ?>>Meat & Poultry</option>
                    <option value="Grains & Cereals" <?php echo ($category === 'Grocery & Cereals') ? 'selected' : ''; ?>>Grains & Cereals</option>
                    <option value="Spices & Herbs" <?php echo ($category === 'Spices & Herbs') ? 'selected' : ''; ?>>Spices & Herbs</option>
                    <option value="Dairy Products" <?php echo ($category === 'Dairy Products') ? 'selected' : ''; ?>>Dairy Products</option>
                    <option value="Seafood" <?php echo ($category === 'Seafood') ? 'selected' : ''; ?>>Seafood</option>
                    <option value="Nuts & Seeds" <?php echo ($category === 'Nuts & Seeds') ? 'selected' : ''; ?>>Nuts & Seeds</option>
                    <option value="Legumes & Beans" <?php echo ($category === 'Legumes & Beans') ? 'selected' : ''; ?>>Legumes & Beans</option>
                    <option value="Beverages" <?php echo ($category === 'Beverages') ? 'selected' : ''; ?>>Beverages</option>
                    <option value="Bakery & Bread" <?php echo ($category === 'Bakery & Bread') ? 'selected' : ''; ?>>Bakery & Bread</option>
                    <option value="Condiments & Sauces" <?php echo ($category === 'Condiments & Sauces') ? 'selected' : ''; ?>>Condiments & Sauces</option>
                    <option value="Snacks & Sweets" <?php echo ($category === 'Snacks & Sweets') ? 'selected' : ''; ?>>Snacks & Sweets</option>
                    <option value="Frozen Foods" <?php echo ($category === 'Frozen Foods') ? 'selected' : ''; ?>>Frozen Foods</option>
                    <option value="Prepared & Canned Foods" <?php echo ($category === 'Prepared & Canned Foods') ? 'selected' : ''; ?>>Prepared & Canned Foods</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-warning w-100" type="submit">Search</button>
            </div>
        </div>
    </form>

    <!-- Add New Dish Button -->
    <a class="btn btn-primary mb-3" href="/dinewell/create_inventory.php" role="button">Add New Item</a>

    <!-- Check for Empty Results -->
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">Item doesn't exist.</div>
    <?php else: ?>
    
        <!-- Menu Table -->
        <table class="table table-dark table-striped">
            <thead>
                <tr style="background-color: transparent;"> 
                    <th colspan="9"></th> 
                    <th style="text-align: right; background-color: transparent; padding: 0;">
                        <a href="/dinewell/deleted_inventory.php" 
                            class="deleted-customers-link">
                            view deleted item
                        </a>
                    </th>
                </tr>
                <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Stock Status</th>
                    <th>Last Updated</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $rowNumber = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $rowNumber++; ?></td>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['item']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo $row['unit']; ?></td>
                        <td><?php echo $row['stock_status']; ?></td>
                        <td><?php echo $row['last_updated']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="/dinewell/edit_inventory.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="/dinewell/delete_inventory.php?id=<?php echo $row['id']; ?>">Delete</a>
                            <a class="btn btn-info btn-sm" href="/dinewell/view_inventory.php?id=<?php echo $row['id']; ?>">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>