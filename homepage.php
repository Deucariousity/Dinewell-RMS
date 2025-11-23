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

$connection = new mysqli("localhost", "root", "", "dinewell");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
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
            background: url('https://images.pexels.com/photos/10749578/pexels-photo-10749578.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
            background-size: cover;
            background-color: #1a1a1a;
            color: #f7a400;
            height: 100%;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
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
        main {
            flex: 1; /* This pushes the footer down */
        }
        .about-us {
            position: relative;
            text-align: right;
            padding: 4rem 5rem; /* Adjust padding as needed */
        }

        .text {
            color: white;
            text-decoration: none;
            display: inline-block; /* Prevents stretching */
            text-align: right; /* Keeps text aligned right */
            max-width: 40rem; /* Controls text width */
        }
        footer {
            background-color: #000;
            color: #f7a400;
            padding: 1rem 0;
            text-align: center;
        }
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
        }
        .footer-item {
            margin: 0 20px;
            text-align: center;
        }
        .footer-heading {
            font-weight: bold;
            font-size: 18px;
            color: #f7a400;
        }
        .footer-link {
            color: white;
            text-decoration: none;
        }
        .footer-link:hover {
            color: #ff7f24;
            text-decoration: underline;
        }
        .footer-text {
            color: white;
            text-decoration: none;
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
            <li class="nav-item">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="logout" class="logout-btn">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<div class="about-us">
    <h1>Welcome to DineWell Restaurant</h1><br>
    <p><a class="text">
        DineWell Restaurant Management System is an innovative platform designed to streamline 
        restaurant operations, enhance customer service, and boost overall business efficiency. 
        It provides an integrated solution for managing various aspects of restaurant operations
    </a></p>
    <p><a class="text">
        At DineWell, we believe that dining should be an unforgettable experience. 
        We offer a wide range of delectable dishes crafted from the freshest ingredients.
        Our mission is to provide exceptional service and create memorable moments 
        with every meal. Come dine with us and experience culinary excellence.
    </a></p>
</div>
<br><br><br><br><br><br>

<footer>
        <div class="footer-container">
            <div class="footer-item">
                <h4 class="footer-heading">Contact Us</h4>
                <p><a class="footer-text">Email:</a> 
                <a href="#" class="footer-link">contact@dinewell.com</a></p>
                <p><a class="footer-text">Phone: +123-456-7890</p>
            </div>

            <div class="footer-item">
                <h4 class="footer-heading">CEO & Founder</h4>
                <p><a class="footer-text">Engr. John Esteve Sabangan Butad</a></p>
                <p><a class="footer-text">Email:</a> 
                <a href='#' class="footer-link">jesb69@gmail.com</a></p>
            </div>

            <div class="footer-item">
                <h4 class="footer-heading">Follow Us</h4>
                <a href="#" class="footer-link">Facebook</a> | 
                <a href="#" class="footer-link">Instagram</a> | 
                <a href="#" class="footer-link">Twitter</a>
                <p>&copy; 2024 DineWell. All rights reserved</p>
            </div>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
