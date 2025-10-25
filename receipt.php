<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['order_receipt'])) {
    echo "No order receipt data found in session.";
    echo '<br><a href="index.php">Go back to dashboard</a>';
    exit();
}

$order = $_SESSION['order_receipt'];
$products = $order['products'];
$total = $order['total'];

// Check if order was confirmed
$confirmed = isset($_POST['confirm_order']);

// If confirmed, we can unset the session receipt
if ($confirmed) {
    unset($_SESSION['order_receipt']);
}
?>

<!-- HTML display below -->
<!DOCTYPE html>
<html>
<head>
    <title>Order Receipt</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        .success-message {
            text-align: center;
            color: green;
            font-weight: bold;
            font-size: 18px;
            margin: 20px 0;
        }
        .center { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>

<?php if ($confirmed): ?>
    <div class="success-message">
        ✅ Your order has been placed successfully!
    </div>
<?php endif; ?>

<h2 style="text-align:center;">Order Receipt</h2>

<table>
    <tr>
        <th>Product</th>
        <th>Price (₱)</th>
        <th>Quantity</th>
        <th>Total (₱)</th>
    </tr>
    <?php foreach ($products as $product): ?>
    <tr>
        <td><?= htmlspecialchars($product['name']) ?></td>
        <td><?= number_format($product['price'], 2) ?></td>
        <td><?= (int)$product['quantity'] ?></td>
        <td><?= number_format($product['total'], 2) ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="3"><strong>Grand Total</strong></td>
        <td><strong><?= number_format($total, 2) ?></strong></td>
    </tr>
</table>

<div class="center">
    <?php if (!$confirmed): ?>
        <form method="post">
            <button type="submit" name="confirm_order">Confirm Order</button>
        </form>
    <?php else: ?>
        <form action="dashboard.php" method="get">
            <button type="submit">Back to Dashboard</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
