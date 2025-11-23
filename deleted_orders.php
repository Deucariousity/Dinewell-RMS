<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /myrestaurant/login.php");
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "myrestaurant";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Fetch deleted customers
$sql = "SELECT * FROM deleted_orders ORDER BY deleted_at DESC";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted Customers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #1a1a1a; /* Dark background */
            color: #f7a400; /* Gold color for text */
        }
        .container {
            margin-top: 50px;
            width: 80%; /* Set container width */
            max-width: 1200px; /* Max width to avoid overly stretched content */
        }
        .table {
            color: #fff; /* White text in table */
        }
        .table th, .table td {
            text-align: center; /* Center-align table content */
        }
        .alert-warning {
            background-color: #ff7f24;
            color: #000;
        }
        a.btn {
            font-weight: bold;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }
        a.btn-back {
            background-color: #007bff;
            color: #fff;
        }
        a.btn-back:hover {
            background-color: #0056b3;
            color: #fff;
        }
        a.btn-restore {
            background-color: #28a745;
            color: #fff;
        }
        a.btn-restore:hover {
            background-color: #218838;
            color: #fff;
        }
        a.btn-delete {
            background-color: #dc3545;
            color: #fff;
        }
        a.btn-delete:hover {
            background-color: #c82333;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Deleted Orders</h2>

    <!-- Check for Empty Results -->
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">No deleted orders found.</div>
    <?php else: ?>

        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer ID</th>
                    <th>Quantity</th>
                    <th>Total Amount</th>
                    <th>Menu ID</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Staff ID</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= htmlspecialchars($row["customer_id"]) ?></td>
                        <td><?= htmlspecialchars($row["quantity"]) ?></td>
                        <td><?= htmlspecialchars($row["total_amount"]) ?></td>
                        <td><?= htmlspecialchars($row["menus_id"]) ?></td>
                        <td><?= htmlspecialchars($row["date"]) ?></td>
                        <td><?= htmlspecialchars($row["status"]) ?></td>
                        <td><?= htmlspecialchars($row["staffs_id"]) ?></td>
                        <td><?= htmlspecialchars($row["deleted_at"]) ?></td>
                        <td>
                            <a class="btn btn-restore btn-sm" href="/myrestaurant/restore_order.php?id=<?= $row['id'] ?>">Restore</a>
                            <a class="btn btn-delete btn-sm" href="/myrestaurant/permanent_delete_order.php?id=<?= $row['id'] ?>" style="margin-left: 10px;">Delete Permanently</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/myrestaurant/index_order.php" class="btn btn-back">Back to List of Orders</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$connection->close();
?>