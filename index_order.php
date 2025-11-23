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

try {
    $connection = new mysqli($servername, $username, $password, $database);
    // Check connection
    if ($connection->connect_error) {
        throw new Exception("Connection failed: " . $connection->connect_error);
    }
    // Pagination and Filtering
    $results_per_page = 10;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $page = max(1, $page); // Ensure page is at least 1
    // Search and filter parameters
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $date = isset($_GET['date']) ? trim($_GET['date']) : '';
    $status = isset($_GET['status']) ? trim($_GET['status']) : '';
    // Prepare the base SQL query with joins
    $sql = "SELECT orders.id, orders.quantity, orders.total_amount, orders.date, orders.status,
            menus.items AS menu_name,
            customers.name AS customer_name,
            staffs.name AS staff_name
        FROM orders
        JOIN menus ON orders.menus_id = menus.id
        JOIN customers ON orders.customer_id = customers.id
        JOIN staffs ON orders.staffs_id = staffs.id
        WHERE 1=1";

    // Prepare parameters for prepared statement
    $params = [];
    $types = '';

    // Add search conditions
    if (!empty($search)) {
        $sql .= " AND (customers.name LIKE ? OR customers.type LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $types .= 'ss';
    }

    // Add date filter
    if (!empty($date)) {
        $sql .= " AND DATE(orders.date) = ?";
        $params[] = $date;
        $types .= 's';
    }

    // Add status filter
    if (!empty($status)) {
        $sql .= " AND orders.status = ?";
        $params[] = $status;
        $types .= 's';
    }

    // Count total results for pagination
    $count_sql = preg_replace('/SELECT.*?FROM/is', 'SELECT COUNT(*) as count FROM', $sql);
    $count_stmt = $connection->prepare($count_sql);
    if (!empty($params)) {
        $count_stmt->bind_param($types, ...$params);
    }
    $count_stmt->execute();
    $count_result = $count_stmt->get_result();
    $total_results = $count_result->fetch_assoc()['count'];
    $total_pages = ceil($total_results / $results_per_page);

    // Pagination calculation
    $offset = ($page - 1) * $results_per_page;
    $sql .= " ORDER BY orders.date DESC LIMIT ? OFFSET ?";
    $params[] = $results_per_page;
    $params[] = $offset;
    $types .= 'ii';

    // Prepare and execute final query
    $stmt = $connection->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

} catch (Exception $e) {
    // Log the error (in a real application, use proper logging)
    error_log($e->getMessage());
    die("An error occurred: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DineWell Restaurant - Order Management</title>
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
        <h2>Order Management</h2>
        
        <!-- Search and Filter Form -->
        <form method="GET" action="">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by customer name or type" 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" 
                           value="<?php echo htmlspecialchars($date); ?>">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php echo $status === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="Completed" <?php echo $status === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="Cancelled" <?php echo $status === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-warning w-100" type="submit">Search</button>
                </div>
            </div>
        </form>

        <!-- Add New Order -->
        <div class="d-flex justify-content-between mb-3">
            <div>
                <a class="btn btn-primary" href="/dinewell/create_order.php" role="button">Add New Order</a>
            </div>
        </div>

        <!-- Check for Empty Results -->
        <?php if ($total_results === 0): ?>
            <div class="alert alert-warning text-center">No orders found.</div>
        <?php else: ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Menu Item</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Staff Name</th>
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
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['menu_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                            <td><?php echo htmlspecialchars($row['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
                            <td>
                                <a class='btn btn-primary btn-sm' href='/dinewell/edit_order.php?id=<?php echo $row['id']; ?>'>Edit</a>
                                <a class='btn btn-danger btn-sm' href='/dinewell/delete_order.php?id=<?php echo $row['id']; ?>'>Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav aria-label="Order page navigation">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; 
                                echo !empty($search) ? '&search=' . urlencode($search) : ''; 
                                echo !empty($date) ? '&date=' . urlencode($date) : ''; 
                                echo !empty($status) ? '&status=' . urlencode($status) : ''; 
                            ?>">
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
<?php
// Close the database connection
$connection->close();
?>