<?php
require 'xml_db.php';  // Use XML database instead of MySQL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Basic validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.'); window.location.href = 'signup.php';</script>";
        exit;
    }
    
    if (strlen($password) < 6) {
        echo "<script>alert('Password must be at least 6 characters long.'); window.location.href = 'signup.php';</script>";
        exit;
    }

    // Check if email already exists
    if ($xmlDb->getUserByEmail($email)) {
        echo "<script>alert('Email already registered! Please login.'); window.location.href = 'login.php';</script>";
        exit;
    }

    // Create user (auto-verified for offline use)
    if ($xmlDb->createUser($email, $password, 'user')) {
        echo "<script>alert('Signup successful! You can now login.'); window.location.href = 'login.php';</script>";
    } else {
        echo "<script>alert('Signup failed. Please try again.'); window.location.href = 'signup.php';</script>";
    }
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Bheng's Signup</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background-image: url('data/img/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            height: 100vh;
            margin: 0;
            font-family: sans-serif;
            backdrop-filter: brightness(0.5);
        }
        .logo-corner {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
        }
        .logo-corner img {
            height: 50px;
            cursor: pointer;
        }
        .signup-box {
            background-color: rgba(255, 182, 193, 0.95);
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        .signup-box h2 {
            color: #e91e63;
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-signup {
            background-color: #e91e63;
            color: white;
            width: 100%;
            border-radius: 10px;
        }
        .btn-signup:hover {
            background-color: #ffb6c1;
            color: black;
        }
        .login-text {
            text-align: center;
            margin-top: 10px;
        }
        .login-text a {
            color: black;
            font-weight: bold;
            text-decoration: none;
        }
        .login-text a:hover {
            text-decoration: underline;
        }
        .captcha-container {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="logo-corner">
    <a href="landingPage.php">
        <img src="data/img/bhengs_logo.png" alt="Bheng's Logo" />
    </a>
</div>

<div class="signup-box">
    <h2>Sign Up</h2>
    <!-- ... (inside .signup-box form) ... -->
<form method="post" novalidate>
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required />
    </div>
    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required />
    </div>
    <button type="submit" class="btn btn-signup">Sign Up</button>
</form>
<!-- ... -->

    <div class="login-text">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>
