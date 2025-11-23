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

$item = $category = $quantity = $unit = $stock_status = $last_updated = "";
$errorMessage = $successMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $item = $_POST["item"];
    $category = $_POST["category"];
    $quantity = $_POST["quantity"];
    $unit = $_POST["unit"];
    $stock_status = $_POST["stock_status"];
    $last_updated = $_POST["last_updated"];

    try {
        if (empty($item) || empty($category) || empty($quantity) || empty($unit) || empty($stock_status) || empty($last_updated)) {
            throw new Exception("All fields are required.");
        }

        $stmt = $connection->prepare("INSERT INTO inventory (item, category, quantity, unit, stock_status, last_updated) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $item, $category, $quantity, $unit, $stock_status, $last_updated);
        $stmt->execute();

        $stmt->close();
        $successMessage = "Item added successfully.";
        header("location: /dinewell/index_inventory.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $errorMessage = "Invalid query: " . $e->getMessage();
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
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
            background: url('https://images.pexels.com/photos/8375475/pexels-photo-8375475.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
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
        <h2>New Item Inventory</h2>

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
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Item</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="item" value="<?php echo $item; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Category</label>
                <div class="col-sm-9">
                    <select class="form-select" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Fruits">Fruits</option>
                        <option value="Vegetables">Vegetables</option>
                        <option value="Meat & Poultry">Meat & Poultry</option>
                        <option value="Seafood">Seafood</option>
                        <option value="Grains & Cereals">Grains & Cereals</option>
                        <option value="Spices & Herbs">Spices & Herbs</option>
                        <option value="Dairy Products">Dairy Products</option>
                        <option value="Nuts & Seeds">Nuts & Seeds</option>
                        <option value="Legumes & Beans">Legumes & Beans</option>
                        <option value="Beverages">Beverages</option>
                        <option value="Bakery & Bread">Bakery & Bread</option>
                        <option value="Condiments & Sauces">Condiments & Sauces</option>
                        <option value="Snacks & Sweets">Snacks & Sweets</option>
                        <option value="Frozen Foods">Frozen Foods</option>
                        <option value="Prepared & Canned Foods">Prepared & Canned Foods</option>
                    </select>                  
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Quantity</label>
                <div class="col-sm-9">
                    <input type="number" class="form-control" name="quantity" id="quantityInput" min="1" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Unit</label>
                <div class="col-sm-9">
                    <select class="form-select" name="unit" required>
                        <option value="">Select Unit</option>
                        <option value="Kilogram_(kg)">Kilogram (kg)</option>
                        <option value="Gram_(g)">Gram (g)</option>
                        <option value="Milligram_(mg)">Milligram (mg)</option>
                        <option value="Pound_(lb)">Pound (lb)</option>
                        <option value="Liter_(L)">Liter (L)</option>
                        <option value="Milliliiter_(mL)">Milliliter (mL)</option>
                        <option value="Gallon_(gal)">Gallon (gal)</option>
                    </select>                
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Stock Status</label>
                <div class="col-sm-9">
                    <select class="form-select" name="stock_status" id="status" required>
                        <option value="default">Select Status</option>
                        <option value="In Stock">In Stock</option>
                        <option value="Out of Stock">Out of Stock</option>
                    </select>
                </div>
                <script>
                document.querySelector('form').addEventListener('submit', function(event) {
                    const statusSelect = document.getElementById('status');
                    if (statusSelect.value === 'default') {
                        alert('Please select a valid status.');
                        event.preventDefault(); // Prevent form submission
                    }
                });
                </script>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Created At</label>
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