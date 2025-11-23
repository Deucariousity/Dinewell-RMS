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
$role = isset($_GET['role']) ? $_GET['role'] : '';

// Build the SQL query
$sql = "SELECT * FROM staffs WHERE name LIKE '%$search%'";

if (!empty($role)) {
    $role = $connection->real_escape_string($role);
    $sql .= " AND role = '$role'";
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
    <h2>Staff Management</h2>
    <form method="GET" action="">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by staff name" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">All Positions</option>
                    <option value="Manager" <?php echo ($role === 'Manager') ? 'selected' : ''; ?>>Manager</option>
                    <option value="Supervisor" <?php echo ($role === 'Supervisor') ? 'selected' : ''; ?>>Supervisor</option>
                    <option value="Chef/Cook" <?php echo ($role === 'Chef/Cook') ? 'selected' : ''; ?>>Chef/Cook</option>
                    <option value="Inventory Clerk" <?php echo ($role === 'Inventory Clerk') ? 'selected' : ''; ?>>Inventory Clerk</option>
                    <option value="Cashier" <?php echo ($role === 'Cashier') ? 'selected' : ''; ?>>Cashier</option>
                    <option value="Security" <?php echo ($role === 'Security') ? 'selected' : ''; ?>>Security</option>
                    <option value="Waiter" <?php echo ($role === 'Waiter') ? 'selected' : ''; ?>>Waiter</option>
                    <option value="Janitor" <?php echo ($role === 'Janitor') ? 'selected' : ''; ?>>Janitor</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-warning w-100" type="submit">Search</button>
            </div>
        </div>
    </form>

    <!-- Add New Customer Button -->
    <a class="btn btn-primary mb-3" href="/dinewell/create_staff.php" role="button">Add New Staff</a>

    <!-- Check for Empty Results -->
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">Staff doesn't exist.</div>
    <?php else: ?>

        <table class="table table-dark table-striped">
            <thead>
                <tr style="background-color: transparent;"> 
                    <th colspan="8"></th> 
                    <th style="text-align: right; background-color: transparent; padding: 0;">
                        <a href="/dinewell/deleted_staff.php" 
                            class="deleted-customers-link">
                            view deleted staff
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
                    <th>Role</th>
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
                        <td>
                            <?php 
                            $shortAddress = mb_strimwidth($row['address'], 0, 25, "...");
                            echo htmlspecialchars($shortAddress); 
                            ?>
                        </td>  
                        <td><?=$row['role'] ?></td>
                        <td><?=$row['created_at']?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="/dinewell/edit_staff.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="/dinewell/delete_staff.php?id=<?php echo $row['id']; ?>">Delete</a>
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