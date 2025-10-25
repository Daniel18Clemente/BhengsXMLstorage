<?php
// index.php - Homepage displaying food categories and menu items (only visible after login)
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bhengs Homemade Korean Food</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-color: #121212;
            color: #fff;
        }
        .navbar {
            background-color: #1f1f1f;
        }
        .navbar-brand,
        .nav-link {
            color: #ffc0cb !important;
        }
        .item-card {
            background-color: #1e1e1e;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(255, 192, 203, 0.1);
            text-align: center;
        }
        .item-card img {
            max-width: 100%;
            border-radius: 8px;
        }
        .btn-pink {
            background-color: #ff69b4;
            color: white;
        }
    </style>
</head>
<body>

    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">Bheng's Korean Food</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ✅ Content -->
    <div class="container mt-4">
        <h1 class="mb-4 text-pink">Welcome to Bheng's Homemade Korean Food</h1>

        <?php
        $xml = simplexml_load_file("data/data.xml");

        foreach ($xml->category as $category) {
            echo "<h2 class='text-pink mb-3'>{$category['name']}</h2>";
            echo "<div class='row'>";
            foreach ($category->item as $item) {
                echo "<div class='col-md-4'>
                        <div class='item-card'>
                            <img src='{$item->image}' alt='{$item->name}'>
                            <h4 class='mt-2'>{$item->name}</h4>
                            <p>{$item->description}</p>
                            <p><strong>₱{$item->price}</strong></p>
                            <form method='post' action='add_to_cart.php'>
                                <input type='hidden' name='item_id' value='{$item['id']}'>
                                <input type='hidden' name='item_name' value='{$item->name}'>
                                <input type='hidden' name='item_price' value='{$item->price}'>
                                <button type='submit' class='btn btn-pink'>Add to Cart</button>
                            </form>
                        </div>
                    </div>";
            }
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>
