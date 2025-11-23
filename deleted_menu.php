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
$sql = "SELECT * FROM deleted_menus ORDER BY deleted_at DESC";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted Menus</title>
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
            font-weight: none;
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
    <h2 class="text-center">Deleted Menus</h2>

    <!-- Check for Empty Results -->
    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-warning text-center">No deleted menu item found.</div>
    <?php else: ?>

        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Availability</th>
                    <th>Preparation Time</th>
                    <th>Deleted At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row["id"] ?></td>
                        <td><?= htmlspecialchars($row["items"]) ?></td>
                        <td><?= htmlspecialchars($row["category"]) ?></td>
                        <td><?= htmlspecialchars($row["price"]) ?></td>
                        <td><?= htmlspecialchars($row["availability"]) ?></td>
                        <td><?= htmlspecialchars($row["preparation_time"]) ?></td>
                        <td><?= htmlspecialchars($row["deleted_at"]) ?></td>
                        <td>
                            <a class="btn btn-restore btn-sm" href="/myrestaurant/restore_menu.php?id=<?= $row['id'] ?>">Restore</a>
                            <a class="btn btn-delete btn-sm" href="/myrestaurant/permanent_delete_menu.php?id=<?= $row['id'] ?>" style="margin-left: 10px;">Delete Permanently</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="/myrestaurant/index_menu.php" class="btn btn-back">Back to List of Menu</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$connection->close();
?>