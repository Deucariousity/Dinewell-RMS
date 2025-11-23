<?php
session_start();
if (!isset($_SESSION["loggedIn"])) {
    header("Location: /dinewell/login.php");
    exit;
}
?>

<?php
// Database
$servername = "localhost";
$username = "root";
$password = "";
$database = "myrestaurant";

// Create Connection
$connection = new mysqli($servername, $username, $password, $database);

$items = $category = $quantity = $unit = $stock_status = $last_updated = "";
$errorMessage = $successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // GET method: Show the data of the inventory

    if (!isset($_GET["id"])) {
        header("location: /dinewell/index_inventory.php");
        exit;
    }

    $id = $_GET["id"];

    // read the row of the selected inventory item from database table
    $sql = "SELECT * FROM inventory WHERE id=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: /dinewell/index_inventory.php");
        exit;
    }

    $item = $row["item"];
    $category = $row["category"];
    $quantity = $row["quantity"];
    $unit = $row["unit"];
    $stock_status = $row["stock_status"];
    $last_updated = $row["last_updated"];

} else {
    // POST method: Update the data of the inventory item

    $id = $_POST["id"];
    $items = $_POST["item"];
    $category = $_POST["category"];
    $quantity = $_POST["quantity"];
    $unit = $_POST["unit"];
    $stock_status = $_POST["stock_status"];
    $last_updated = $_POST["last_updated"];

    do {
        if (empty($id) || empty($items) || empty($category) || empty($quantity) || empty($unit) || empty($stock_status) || empty($last_updated)) {
            $errorMessage = "All the fields are required";
            break;
        }

        $sql = "UPDATE inventory SET item = ?, category = ?, quantity = ?, unit = ?, stock_status = ?, last_updated = ? WHERE id = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("ssisssi", $items, $category, $quantity, $unit, $stock_status, $last_updated, $id);

        if ($stmt->execute()) {
            $successMessage = "Inventory updated correctly.";
            header("Location: /dinewell/index_inventory.php");
            exit;
        } else {
            $errorMessage = "Error: " . $stmt->error;
            break;
        }

    } while (false);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Restaurant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: url('https://images.pexels.com/photos/11458661/pexels-photo-11458661.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
            background-size: cover;
            background-color: #222;
            color: #fff;
        }

        .container {
            background-color: #333;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        h2 {
            color: orange;
        }

        .form-control {
            background-color: #444;
            color: #fff;
            border: none;
        }

        .form-control:focus {
            background-color: #555;
            color: #fff;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
        }

        .btn-outline-primary {
            border: 1px solid #007bff;
            color: #007bff;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Inventory</h2>

        <?php
        if (!empty($errorMessage)) {
            echo "
            <div class='alert alert-warning alert-dismissable fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        }
        ?>

        <form method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">

            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Item</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="item" value="<?php echo $item; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Category</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="category" value="<?php echo $category; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Quantity</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="quantity" value="<?php echo $quantity; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Unit</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="unit" value="<?php echo $unit; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Stock Status</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="stock_status" value="<?php echo $stock_status; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Last Updated</label>
                <div class="col-sm-9">
                    <input type="date" class="form-control" name="last_updated" value="<?php echo date('Y-m-d'); ?>" readonly>
                </div>
            </div>

            <?php
            if (!empty($successMessage)) {
                echo "
                <div class='row mb-3'>
                    <div class='offset-sm-3 col-sm-9'>
                        <div class='alert alert-success alert-dismissable fade show' role='alert'>
                            <strong>$successMessage</strong>
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>
                    </div>
                </div>
                ";
            }
            ?>

            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-4 d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                <div class="col-sm-4 d-grid">
                    <a class="btn btn-outline-primary" href="/dinewell/index_inventory.php" role="button">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
