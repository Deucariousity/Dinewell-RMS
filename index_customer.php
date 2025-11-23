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

// Pagination settings
$records_per_page = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Count total records
$count_sql = "SELECT COUNT(*) AS total FROM customers WHERE name LIKE '%$search%'";
if (!empty($type)) {
    $type = $connection->real_escape_string($type);
    $count_sql .= " AND type = '$type'";
}
$count_result = $connection->query($count_sql);
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Build the SQL query with pagination
$sql = "SELECT * FROM customers WHERE name LIKE '%$search%'";
if (!empty($type)) {
    $sql .= " AND type = '$type'";
}
$sql .= " LIMIT $records_per_page OFFSET $offset";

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
    <h2>Customer Management</h2>
    <form method="GET" action="">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control" placeholder="Search by customer name" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <select name="type" class="form-select">
                    <option value="">All Types</option>
                    <option value="Regular" <?php echo ($type === 'Regular') ? 'selected' : ''; ?>>Regular</option>
                    <option value="Critic" <?php echo ($type === 'Critic') ? 'selected' : ''; ?>>Critic</option>
                    <option value="Loyal" <?php echo ($type === 'Loyal') ? 'selected' : ''; ?>>Loyal</option>
                    <option value="VIP" <?php echo ($type === 'VIP') ? 'selected' : ''; ?>>VIP</option>
                    <option value="Business" <?php echo ($type === 'Business') ? 'selected' : ''; ?>>Business</option>
                    <option value="First-Time" <?php echo ($type === 'First-Time') ? 'selected' : ''; ?>>First-Time</option>
                    <option value="Walk-In" <?php echo ($type === 'Walk-In') ? 'selected' : ''; ?>>Walk-In</option>
                    <option value="Vlogger" <?php echo ($type === 'Vlogger') ? 'selected' : ''; ?>>Vlogger</option>
                    <option value="Reservation" <?php echo ($type === 'Reservation') ? 'selected' : ''; ?>>Reservation</option>
                    <option value="Occasional" <?php echo ($type === 'Occasional') ? 'selected' : ''; ?>>Occasional</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-warning w-100" type="submit">Search</button>
            </div>
        </div>
    </form>

    <!-- Add New Customer Button -->
    <a class="btn btn-primary mb-3" href="/dinewell/create_customer.php" role="button">Add New Customer</a>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">Customer doesn't exist.</div>
    <?php else: ?>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Type</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $rowNumber = $offset + 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $rowNumber++; ?></td>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['type']); ?></td>
                        <td>
                            <a class="btn btn-primary btn-sm" href="edit_customer.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-danger btn-sm" href="delete_customer.php?id=<?php echo $row['id']; ?>">Delete</a>
                            <a class="btn btn-info btn-sm" href="/dinewell/view_customer.php?id=<?php echo $row['id']; ?>">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <nav aria-label="Customer page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&type=<?php echo urlencode($type); ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
