<?php
session_start();

$validEmail = "official@myrestaurant.com";
$validPassword = "securepin";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    if ($email === $validEmail && $password === $validPassword) {
        $_SESSION["loggedIn"] = true;
        header("Location: /dinewell/homepage.php");
        exit;
    } else {
        $errorMessage = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - My Restaurant</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
        background: url('https://images.pexels.com/photos/941861/pexels-photo-941861.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1260&amp;h=750&amp;dpr=1') no-repeat center center fixed;
        background-size: cover; /* Ensure the image covers the entire viewport */
        font-family: Arial, sans-serif;
        color: white;
        }
        
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background-color: #444;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .login-container h1 {
            text-align: center;
            color: #f5720b; /* Orange color for title */
            margin-bottom: 20px;
        }
        .login-container label {
            font-weight: none;
            color: white;
        }
        .login-container input {
            background-color: #444;
            border: 2px solid #f5720b; /* Orange border */
            border-radius: 5px;
            padding: 10px;
        }
        .login-container button {
            width: 100%;
            background-color: #f5720b; /* Orange button */
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            padding: 10px;
        }
        .login-container button:hover {
            background-color: #d65e09; /* Darker orange on hover */
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
            text-align: center;
        }
        h1 {
        font-family: 'Lucida Handwriting', cursive;
        font-weight: none;
        -webkit-text-stroke: 1px #d65e09;  /* White stroke */
        color: #fff;                 /* Inner text color */

    }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>DineWell Restaurant</h1>
        <h3 class="text-center mb-4">Login</h3>
        <?php if (!empty($errorMessage)): ?>
            <div class="error-message"><?php echo $errorMessage; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

