<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bheng's Homemade - Welcome</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background: url('data/img/bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #e91e63;
        }
        .navbar-brand {
            font-weight: bold;
            color: black !important;
            font-size: 26px;
        }
        .navbar a {
            color: white !important;
            margin-right: 20px;
            font-weight: 500;
        }
        .navbar a:hover {
            color: lightpink !important;
        }
        .hero {
            text-align: center;
            margin: auto;
            margin-top: 100px;
            margin-bottom: 40px;
        }
        .hero img {
            width: 500px;
            display: block;
            margin: 0 auto;
        }
        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .gallery .card {
            cursor: pointer;
            background-color: #1a1a1a;
            border: 1px solid pink;
            transition: 0.3s;
        }
        .gallery .card:hover {
            transform: scale(1.03);
            border-color: lightpink;
        }
        .card-title {
            color: white;
        }
        /* Optional: Hide default scrollbar for clean look */
        ::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
        footer {
            background-color: #e91e63;
            color: black;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Bheng's</a>
        <div class="ms-auto">
            <a class="nav-link d-inline" href="#about">About Us</a>
            <a class="nav-link d-inline" href="signup.php">Sign Up</a>
            <a class="nav-link d-inline" href="login.php">Login</a>
        </div>
    </div>
</nav>

<!-- Hero / Logo Section -->
<div class="container hero">
    <img src="data/img/bhengs_logo.png" alt="Bheng's Logo">
    <h2 class="mt-3">Welcome to Bheng's Homemade Delights</h2>
</div>

<!-- Gallery (normal page flow) -->
<div class="container gallery mb-5">
    <div class="row g-4">
        <?php
        $products = [
            ['name' => 'Kimchibap', 'img' => 'product_images/kimchibap.jpg'],
            ['name' => 'Tteok', 'img' => 'product_images/TTEOK.jpg'],
            ['name' => 'Rabok', 'img' => 'product_images/RABOK.jpg'],
            ['name' => 'Ramen', 'img' => 'product_images/RAMEN.jpg'],
            ['name' => 'Pork With Egg', 'img' => 'product_images/porkwegg.jpg'],
            ['name' => 'Radish Kimchi', 'img' => 'product_images/radishkimchi.jpg'],
            ['name' => 'Palabok', 'img' => 'product_images/palabok.jpg'],
            ['name' => 'Oden', 'img' => 'product_images/ODEN.jpg'],
            ['name' => 'Palitaw', 'img' => 'product_images/palitaw.jpg'],
            ['name' => 'Maja', 'img' => 'product_images/Maja.jpg'],
            ['name' => 'Pichi-Pichi', 'img' => 'product_images/pichi.jpg'],
            ['name' => 'Pansit', 'img' => 'product_images/pansit.jpg']
        ];

        foreach ($products as $prod):
        ?>
        <div class="col-md-3">
            <div class="card" onclick="window.location='login.php?login=true'">
                <img src="<?= $prod['img'] ?>" class="card-img-top" alt="<?= $prod['name'] ?>">
                <div class="card-body text-center">
                    <h5 class="card-title"><?= $prod['name'] ?></h5>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Footer -->
<footer id="about" class="py-4 text-center">
    <div class="container">
        <h4>About Bheng's Homemade</h4>
        <p>
            Bheng’s Homemade brings you the best of Korean and Filipino dishes made with love.<br>
            We aim to serve delicious, affordable, and authentic homemade meals to satisfy your cravings!
        </p>
    </div>
</footer>

</body>
</html>
