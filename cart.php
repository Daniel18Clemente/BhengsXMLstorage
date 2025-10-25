<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$cartFile = 'data/cart.xml';
$total = 0;

if (!file_exists($cartFile)) {
    die("No items in cart.");
}

// Load XML and find user's cart
$xml = simplexml_load_file($cartFile);
$userCart = null;
foreach ($xml->user as $user) {
    if ((string)$user['email'] === $email) {
        $userCart = $user;
        break;
    }
}

if (!$userCart) {
    exit('User cart not found');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="cart.css">
</head>
<body class="cart-page">
<div class="container cart-container">

    <h2>Your Cart</h2>

    <form action="dashboard.php" method="get" style="text-align: center;">
        <button type="submit" class="back-btn">Back to Dashboard</button>
    </form>

    <?php if ($userCart && count($userCart->item) > 0): ?>

    <form method="post" action="update_cart.php">

        <table class="cart-table">
            <tr>
                <th>Item</th>
                <th>Price (₱)</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
            <?php
            $total = 0;
            foreach ($userCart->item as $item):
                $name = trim((string)$item->name);
                $price = (float) trim((string)$item->price);
                $quantity = (int) $item->quantity;
                $itemTotal = $price * $quantity;
                $total += $itemTotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($name) ?></td>
                <td><?= number_format($price, 2) ?></td>
                <td>
                    <input type="number" 
                           name="quantities[<?= htmlspecialchars($item['id']) ?>]" 
                           class="cart-qty-input"
                           value="<?= $quantity ?>" 
                           min="1" 
                           data-id="<?= htmlspecialchars($item['id']) ?>">
                </td>
                <td>₱<?= number_format($itemTotal, 2) ?></td>
                <td>
                    <button class="remove-btn" data-id="<?= htmlspecialchars($item['id']) ?>">Remove</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" class="total">Grand Total</td>
                <td colspan="2" class="total">₱<?= number_format($total, 2) ?></td>
            </tr>
        </table>
    </form>

    <form method="post" action="checkout.php">
        <button type="submit" class="checkout-btn">Checkout</button>
    </form>

    <?php else: ?>
        <p class="empty">Your cart is empty.</p>
    <?php endif; ?>

</div>

<script src="assets/js/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // Quantity update AJAX
    $('input[type="number"]').on('change', function() {
        const itemId = $(this).data('id');
        const newQty = $(this).val();

        $.ajax({
            url: 'update_cart_ajax.php',
            type: 'POST',
            data: {
                item_id: itemId,
                quantity: newQty
            },
            success: function(response) {
                location.reload(); // Reload to show updated totals
            },
            error: function() {
                alert('Failed to update cart. Please try again.');
            }
        });
    });

    // Remove item AJAX
    $('.remove-btn').on('click', function(e) {
        e.preventDefault(); // prevent form submit or button default

        const itemId = $(this).data('id');

        if (!confirm('Are you sure you want to remove this item?')) {
            return;
        }

        $.ajax({
            url: 'remove_item_ajax.php',
            type: 'POST',
            data: { item_id: itemId },
            success: function(response) {
                location.reload(); // Reload to update cart
            },
            error: function() {
                alert('Failed to remove item. Please try again.');
            }
        });
    });

});
</script>
</body>
</html>
