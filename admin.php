<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Load transactions.xml
$ordersFile = 'data/transactions.xml';
$ordersXml = simplexml_load_file($ordersFile) or die("Failed to load orders data.");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - Bheng's Homemade</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar {
            background-color: #e91e63;
        }
        .navbar a {
            color: white !important;
            margin-right: 20px;
        }
        .navbar a:hover {
            color: #ffe6ef !important;
        }
        .order-card {
            background-color: #e9f2ff;
            border: 1px solid #007BFF;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
        }
        .btn-pink {
            background-color: #e91e63;
            color: white;
            border: none;
        }
        .btn-pink:hover {
            background-color: #ff80ab;
            color: #121212;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Admin Panel</span>
        <div class="navbar-nav">
            <a class="nav-link text-white" href="user_management.php">Users</a>
            <a class="nav-link text-white active" href="admin.php">Dashboard</a>
            <a class="nav-link text-white active" href="transactions.php">Transactions</a>
            <a class="nav-link text-white" href="admin_manage_prod.php">Manage Products</a>
            <a class="nav-link text-white" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <h2 class="mt-5 mb-3">All Orders</h2>
    <?php $transactions = [];
        foreach ($ordersXml->transaction as $order) {
            $transactions[] = $order;
        }
        $transactions = array_reverse($transactions);
        ?>

        <?php if (count($transactions) > 0): ?>
            <?php foreach ($transactions as $order): ?>

            <div class="order-card">
                <p><strong>Order ID:</strong> <?= htmlspecialchars($order['id'] ?? 'N/A') ?></p>
                <p><strong>User Email:</strong> <?= htmlspecialchars($order->email) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($order->date) ?></p>
                <p><strong>Total:</strong> ₱<?= number_format((float)$order->total, 2) ?></p>
                <strong>Items:</strong>
                <ul>
                    <?php foreach ($order->items->item as $item): ?>
                        <li>
                            <?= htmlspecialchars($item->name) ?> - Quantity: <?= (int)$item->quantity ?> - Price: ₱<?= number_format((float)$item->price, 2) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center text-muted">No orders found.</p>
    <?php endif; ?>
</div>

</body>
</html>
