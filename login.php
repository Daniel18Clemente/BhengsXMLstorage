<?php
session_start();
require 'xml_db.php';  // Use XML database instead of MySQL

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "Please enter both email and password.";
    } else {
        // Lookup user by email using XML database
        $user = $xmlDb->getUserByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            if (!$user['is_verified']) {
                $error = "Please verify your email before logging in.";
            } else {
                session_regenerate_id(true);
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: dashboard.php");
                }
                exit;
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Bheng's Login</title>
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
        .login-box {
            background-color: rgba(255, 182, 193, 0.95);
            padding: 30px;
            border-radius: 20px;
            width: 350px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .login-box h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-login {
            background-color: #e91e63;
            color: white;
            width: 100%;
            border-radius: 10px;
        }
        .btn-login:hover {
            background-color: #ffb6c1;
            color: black;
        }
        .signup-text,
        .forgot-text {
            text-align: center;
            margin-top: 10px;
        }
        .signup-text a,
        .forgot-text a {
            color: black;
            font-weight: bold;
            text-decoration: none;
        }
        .signup-text a:hover,
        .forgot-text a:hover {
            text-decoration: underline;
        }
        .error-msg {
            text-align: center;
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="logo-corner">
    <a href="landingPage.php">
        <img src="data/img/bhengs_logo.png" alt="Bheng's Logo" />
    </a>
</div>

<div class="login-box">
    <h2>Login</h2>
    <?php if (isset($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" novalidate>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required />
        </div>
        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required />
        </div>
        <button type="submit" class="btn btn-login">Login</button>
    </form>

    <div class="signup-text">
        Don't have an account? <a href="signup.php">Sign up</a>
    </div>
</div>

</body>
</html>
