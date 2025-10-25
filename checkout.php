<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$quantities = $_POST['quantities'] ?? [];

// Load cart XML
$cartFile = 'data/cart.xml';
if (!file_exists($cartFile)) {
    die("Cart data missing.");
}
$xml = simplexml_load_file($cartFile);

// Find user's cart
$userCart = null;
foreach ($xml->user as $user) {
    if ((string)$user['email'] === $email) {
        $userCart = $user;
        break;
    }
}

if (!$userCart) {
    die("No cart found for user.");
}

// Update quantities in cart according to posted values
$total = 0;
foreach ($userCart->item as $item) {
    $id = (string)$item['id'];
    if (isset($quantities[$id]) && is_numeric($quantities[$id]) && $quantities[$id] > 0) {
        $item->quantity = (int)$quantities[$id];
    }
    $total += ((float)$item->price) * ((int)$item->quantity);
}

// Optionally save the updated cart back to XML file (uncomment if needed)
// $xml->asXML($cartFile);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Receipt</title>
    <style>
        body {
            background-color:rgb(0, 0, 0);
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 40px 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: auto;
            background-color: #ff80ab;
            border-radius: 12px;
            overflow: hidden;
            color:rgb(0, 0, 0);
            box-shadow: 0 6px 15px rgba(233, 30, 99, 0.6);
        }
        th, td {
            padding: 15px 20px;
            text-align: center;
            font-weight: 600;
        }
        th {
            background-color: #ff80ab;
        }
        tr:nth-child(even) {
            background-color: #f48fb1;
            color: #3a003a;
        }
        tr:hover {
            background-color: #ff99c2;
            color: #fff;
        }
        td:last-child {
            font-weight: 700;
        }
        .total-row td {
            font-weight: 800;
            font-size: 1.2rem;
        }
        form.confirm-order, form.back-to-cart {
            text-align: center;
            margin-top: 30px;
        }
        form.confirm-order button, form.back-to-cart button {
            background-color: #fff; 
            color: #e91e63; 
            border: none; 
            padding: 12px 30px; 
            border-radius: 10px; 
            font-weight: 700; 
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 4px 10px rgba(233, 30, 99, 0.5);
            transition: background-color 0.3s, color 0.3s;
            margin: 5px;
        }
        form.confirm-order button:hover, form.back-to-cart button:hover {
            background-color: #ff80ab;
            color: #fff;
        }
    </style>
</head>
<body>
<div class="container cart-container">
    <h2>Receipt</h2>

    <table>
        <tr>
            <th>Item</th>
            <th>Price (₱)</th>
            <th>Quantity</th>
            <th>Subtotal (₱)</th>
        </tr>
        <?php foreach ($userCart->item as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item->name) ?></td>
                <td><?= number_format((float)$item->price, 2) ?></td>
                <td><?= (int)$item->quantity ?></td>
                <td><?= number_format(((float)$item->price) * ((int)$item->quantity), 2) ?></td>
            </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="3">Total</td>
            <td><?= number_format($total, 2) ?></td>
        </tr>
    </table>

    <!-- Confirm Order button -->
    <form method="post" action="confirm_order.php" class="confirm-order">
        <button type="submit">Confirm Order</button>
    </form>

    <!-- Back to Cart button -->
    <form action="cart.php" method="get" class="back-to-cart">
        <button type="submit">Back to Cart</button>
    </form>

</div>


</body>
</html> 