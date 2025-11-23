<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

// Handle logout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    session_destroy();
    header("Location: /dinewell/login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "dinewell";

$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Search and filter logic
$search = isset($_GET['search']) ? $_GET['search'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

// Build the SQL query
$sql = "SELECT * FROM suppliers WHERE name LIKE '%$search%'";

if (!empty($type)) {
    $type = $connection->real_escape_string($type);
    $sql .= " AND type = '$type'";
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
            background-color: #1a1a1a; 
            color: #f7a400; 
        }
        .navbar {
            background-color: #000; 
        }
        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #f5720b; 
        }
        .navbar-brand:hover {
            color: #ff7f24; 
        }
        .nav-link {
            color: #fff; 
        }
        .nav-link:hover {
            color: #f5720b; 
        }
        .logout-btn {
            background-color: #f5720b; 
            color: #000; 
            font-weight: bold;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background-color: #ff7f24; 
            color: #fff; 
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
    <h2>Supplier Management</h2>
    <form method="GET" action="">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by supplier name or supplier type" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="type" class="form-select">
                    <option value="">Type of Supplier</option>
                    <option value="Fruits" <?php echo ($type === 'Fruits') ? 'selected' : ''; ?>>Fruits</option>
                    <option value="Vegetables" <?php echo ($type === 'Vegetables') ? 'selected' : ''; ?>>Vegetables</option>
                    <option value="Meat & Poultry" <?php echo ($type === 'Meat & Poultry') ? 'selected' : ''; ?>>Meat & Poultry</option>
                    <option value="Grains & Cereals" <?php echo ($type === 'Grocery & Cereals') ? 'selected' : ''; ?>>Grains & Cereals</option>
                    <option value="Spices & Herbs" <?php echo ($type === 'Spices & Herbs') ? 'selected' : ''; ?>>Spices & Herbs</option>
                    <option value="Dairy Products" <?php echo ($type === 'Dairy Products') ? 'selected' : ''; ?>>Dairy Products</option>
                    <option value="Seafood" <?php echo ($type === 'Seafood') ? 'selected' : ''; ?>>Seafood</option>
                    <option value="Nuts & Seeds" <?php echo ($type === 'Nuts & Seeds') ? 'selected' : ''; ?>>Nuts & Seeds</option>
                    <option value="Legumes & Beans" <?php echo ($type === 'Legumes & Beans') ? 'selected' : ''; ?>>Legumes & Beans</option>
                    <option value="Beverages" <?php echo ($type === 'Beverages') ? 'selected' : ''; ?>>Beverages</option>
                    <option value="Bakery & Bread" <?php echo ($type === 'Bakery & Bread') ? 'selected' : ''; ?>>Bakery & Bread</option>
                    <option value="Condiments & Sauces" <?php echo ($type === 'Condiments & Sauces') ? 'selected' : ''; ?>>Condiments & Sauces</option>
                    <option value="Snacks & Sweets" <?php echo ($type === 'Snacks & Sweets') ? 'selected' : ''; ?>>Snacks & Sweets</option>
                    <option value="Frozen Foods" <?php echo ($type === 'Frozen Foods') ? 'selected' : ''; ?>>Frozen Foods</option>
                    <option value="Prepared & Canned Foods" <?php echo ($type === 'Prepared & Canned Foods') ? 'selected' : ''; ?>>Prepared & Canned Foods</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-warning w-100" type="submit">Search</button>
            </div>
        </div>
    </form>

    <!-- Add New Customer Button -->
    <a class="btn btn-primary mb-3" href="/dinewell/create_supplier.php" role="button">Add New Supplier</a>

    <!-- Check for Empty Results -->
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">Supplier doesn't exist.</div>
    <?php else: ?>

        <table class="table table-dark table-striped">
            <thead>
                <tr style="background-color: transparent;"> 
                    <th colspan="8"></th> 
                    <th style="text-align: right; background-color: transparent; padding: 0;">
                        <a href="/dinewell/deleted_supplier.php" 
                            class="deleted-customers-link">
                            view deleted supplier
                        </a>
                    </th>
                </tr>
                <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Type</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $rowNumber = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $rowNumber++; ?></td>
                        <td><?=$row['id'] ?></td>
                        <td><?=$row["name"] ?></td>
                        <td><?=$row["email"] ?></td>
                        <td><?=$row["phone"] ?></td>
                        <td><?=$row['address']?></td>
                        <td><?=$row['type'] ?></td>
                        <td><?=$row['created_at']?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="/dinewell/edit_supplier.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="/dinewell/delete_supplier.php?id=<?php echo $row['id']; ?>">Delete</a>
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