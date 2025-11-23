<?php
session_start();

if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "dinewell";
$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : date('Y-m-d');

// Build the SQL query with LEFT JOINs
$sql = "SELECT 
            IFNULL(payment.id, '-') AS payment_id, 
            IFNULL(payment.amount_paid, 0) AS amount_paid, 
            IFNULL(payment.payment_method, 'Not Paid') AS payment_method, 
            IFNULL(payment.payment_date, 'Pending') AS payment_date,
            IFNULL(payment.payment_status, 'Pending') AS payment_status,
            orders.id AS order_id, 
            orders.total_amount AS order_total,
            customers.id AS customer_id, 
            customers.name AS customer_name, 
            staffs.id AS staffs_id, 
            staffs.name AS staffs_name
        FROM orders
        LEFT JOIN payment ON orders.id = payment.order_id
        LEFT JOIN customers ON orders.customer_id = customers.id
        LEFT JOIN staffs ON orders.staffs_id = staffs.id
        WHERE DATE(orders.date) = ?";

$params = [$date];
$types = "s";

// Search filter for customer name
if (!empty($search)) {
    $sql .= " AND customers.name LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

// Prepare and execute query
$stmt = $connection->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $connection->error);
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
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
        .container, .deleted-transaction-link {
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
        .deleted-transaction-link {
            color: gray; 
            text-decoration: none; 
            font-size: 12px;
            font-weight: bold;
        }

        .deleted-transaction-link:hover {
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
        <h2>Transaction Details</h2>
        
        <form method="GET" action="">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by customer name" 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <input type="date" name="date" class="form-control" 
                           value="<?php echo htmlspecialchars($date); ?>">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-warning w-100" type="submit">Search</button>
                </div>
            </div>
        </form>

        <?php if ($result->num_rows === 0): ?>
            <div class="alert alert-warning text-center">
                No transactions found.
                <?php echo !empty($date) ? "for the selected date." : ""; ?>
            </div>
        <?php else: ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Customer Name</th>
                        <th>Payment Method</th>
                        <th>Order Total</th>
                        <th>Amount Paid</th>
                        <th>Payment Status</th>
                        <th>Staff Name</th>
                        <th>Payment Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['payment_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['customer_name'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                            <td><?php echo isset($row['order_total']) ? number_format($row['order_total'], 2) : 'N/A'; ?></td>
                            <td><?php echo number_format($row['amount_paid'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['payment_status']); ?></td>
                            <td><?php echo htmlspecialchars($row['staffs_name']); ?></td>
                            <td><?php echo date('Y-m-d H:i:s', strtotime($row['payment_date'])); ?></td>
                            <td>
                                <a class="btn btn-danger btn-sm" 
                                   href="/dinewell/delete_transaction.php?id=<?php echo $row['payment_id']; ?>">
                                    Delete
                                </a>
                                <a class="btn btn-info btn-sm" 
                                   href="/dinewell/view_transaction.php?id=<?php echo $row['payment_id']; ?>">
                                    View
                                </a>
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