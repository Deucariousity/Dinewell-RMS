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

$id = $name = $email = $phone = $address = $type = "";
$errorMessage = $successMessage = "";

if ( $_SERVER['REQUEST_METHOD'] == 'GET' ) {
    // GET method: Show the data of the customer

    if ( !isset($_GET["id"]) ) {
        header("location: /dinewell/index_supplier.php");
        exit; 
    }

    $id = $_GET["id"];

    // read the row of the selected client from database table
    $sql = "SELECT * FROM suppliers WHERE id=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: /dinewell/index_supplier.php");
        exit; 
    }

    $name = $row["name"];
    $email = $row["email"];
    $phone = $row["phone"];
    $address = $row["address"];
    $type = $row["type"];
}
else {
    // POST method: Update the data of the customer

    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $type = $_POST["type"];

    do {
        if ( empty($id) || empty($name) || empty($email) || empty($phone) || empty($address) || empty($type) ) {
            $errorMessage = "All the fields are required";
            break;
        }

        $sql = "UPDATE suppliers " . 
               "SET name = '$name', email = '$email', phone = '$phone', address = '$address', type = '$type' " . 
               "WHERE id = $id";

        $result = $connection->query($sql);

        if (!$result) {
            $errorMessage = "Invalid Query: " . $connection->error;
            break;
        }

        $successMessage = "Supplier updated correctly.";

        header("location: /dinewell/index_supplier.php");
        exit; 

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
            background: url('https://images.pexels.com/photos/5793771/pexels-photo-5793771.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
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
        <h2>Edit Supplier</h2>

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
                <label class="col-sm-3 col-form-label">Name</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="name" value="<?php echo $name; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Email</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="email" value="<?php echo $email; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Phone</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="phone" value="<?php echo $phone; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Address</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="address" value="<?php echo $address; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Type</label>
                <div class="col-sm-9">
                    <select class="form-control" name="type" required>
                    <option value="Fruits" <?= $type == 'Fruits' ? 'selected' : ''; ?>>Fruits</option>
                        <option value="Vegetables" <?php $type == 'Vegetables' ? 'selected' : ''; ?>>Vegetables</option>
                        <option value="Meat & Poultry" <?php $type == 'Meat & Poultry' ? 'selected' : ''; ?>>Meat & Poultry</option>
                        <option value="Grains & Cereals" <?php $type === 'Grocery & Cereals' ? 'selected' : ''; ?>>Grains & Cereals</option>
                        <option value="Spices & Herbs" <?php $type === 'Spices & Herbs' ? 'selected' : ''; ?>>Spices & Herbs</option>
                        <option value="Dairy Products" <?php $type === 'Dairy Products' ? 'selected' : ''; ?>>Dairy Products</option>
                        <option value="Seafood" <?php $type === 'Seafood' ? 'selected' : ''; ?>>Seafood</option>
                        <option value="Nuts & Seeds" <?php $type === 'Nuts & Seeds' ? 'selected' : ''; ?>>Nuts & Seeds</option>
                        <option value="Legumes & Beans" <?php $type === 'Legumes & Beans' ? 'selected' : ''; ?>>Legumes & Beans</option>
                        <option value="Beverages" <?php $type === 'Beverages' ? 'selected' : ''; ?>>Beverages</option>
                        <option value="Bakery & Bread" <?php $type === 'Bakery & Bread' ? 'selected' : ''; ?>>Bakery & Bread</option>
                        <option value="Condiments & Sauces" <?php $type === 'Condiments & Sauces' ? 'selected' : ''; ?>>Condiments & Sauces</option>
                        <option value="Snacks & Sweets" <?php $type === 'Snacks & Sweets' ? 'selected' : ''; ?>>Snacks & Sweets</option>
                        <option value="Frozen Foods" <?php $type === 'Frozen Foods' ? 'selected' : ''; ?>>Frozen Foods</option>
                        <option value="Prepared & Canned Foods" <?php $type === 'Prepared & Canned Foods' ? 'selected' : ''; ?>>Prepared & Canned Foods</option>
                    </select>                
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
                    <a class="btn btn-outline-primary" href="/dinewell/index_supplier.php" role="button">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>