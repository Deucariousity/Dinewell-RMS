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

$items = $category = $price = $availability = $preparation_time = "";
$errorMessage = $successMessage = "";

if ( $_SERVER['REQUEST_METHOD'] == 'GET' ) {
    // GET method: Show the data of the customer

    if ( !isset($_GET["id"]) ) {
        header("location: /dinewell/index_menu.php");
        exit; 
    }

    $id = $_GET["id"];

    // read the row of the selected client from database table
    $sql = "SELECT * FROM menus WHERE id=$id";
    $result = $connection->query($sql);
    $row = $result->fetch_assoc();

    if (!$row) {
        header("location: /dinewell/index_menu.php");
        exit; 
    }

    $items = $row["items"];
    $category = $row["category"];
    $price = $row["price"];
    $availability = $row["availability"];
    $preparation_time = $row["preparation_time"];
}
else {
    // POST method: Update the data of the customer

    $id = $_POST["id"];
    $items = $_POST["items"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $availability = $_POST["availability"];
    $preparation_time = $_POST["preparation_time"];

    do {
        if ( empty($id) || empty($items) || empty($category) || empty($price) || empty($availability) || empty($preparation_time) ) {
            $errorMessage = "All the fields are required";
            break;
        }
    
        // Prepared Statement to update menu item
        $stmt = $connection->prepare("UPDATE menus SET items = ?, category = ?, price = ?, availability = ?, preparation_time = ? WHERE id = ?");
        
        // Bind parameters to the prepared statement (s for string, i for integer)
        $stmt->bind_param("sssssi", $items, $category, $price, $availability, $preparation_time, $id);
        
        // Execute the prepared statement
        $result = $stmt->execute();
    
        if (!$result) {
            $errorMessage = "Invalid Query: " . $stmt->error;
            break;
        }
    
        $successMessage = "Menu updated correctly.";
    
        header("location: /dinewell/index_menu.php");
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
            background: url('https://images.pexels.com/photos/11959769/pexels-photo-11959769.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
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
        <h2>Edit Menu</h2>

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
                    <input type="text" class="form-control" name="items" value="<?php echo $items; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Category</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="category" value="<?php echo $category; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Price</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="price" value="<?php echo $price; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Availability</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="availability" value="<?php echo $availability; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label">Preparation Time</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="preparation_time" value="<?php echo $preparation_time; ?>">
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
                    <a class="btn btn-outline-primary" href="/dinewell/index_menu.php" role="button">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>