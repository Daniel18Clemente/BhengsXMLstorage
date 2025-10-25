<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$cartFile = 'cart.xml';

if (!file_exists($cartFile)) {
    die("Cart file not found.");
}

$xml = simplexml_load_file($cartFile);

$userToRemoveIndex = null;
$total = 0;
$productsList = [];

foreach ($xml->user as $i => $user) {
    if ((string)$user['email'] === $email) {
        foreach ($user->item as $item) {
            $name = (string)$item->name;
            $price = (float)$item->price;
            $quantity = (int)$item->quantity;
            $itemTotal = $price * $quantity;
            $total += $itemTotal;

            $productsList[] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity,
                'total' => $itemTotal
            ];
        }
        $userToRemoveIndex = $i;
        break;
    }
}

if ($userToRemoveIndex !== null) {
    // Remove user cart from XML after order placed
    unset($xml->user[$userToRemoveIndex]);
    $xml->asXML($cartFile);
}

// Make sure products exist before setting session
if (count($productsList) > 0) {
    $_SESSION['order_receipt'] = [
        'products' => $productsList,
        'total' => $total
    ];

    // Redirect to receipt page
    header("Location: receipt.php");
    exit();
} else {
    // No products found in cart - handle gracefully
    echo "Your cart is empty. Please add items before placing an order.";
    echo '<br><a href="cart.php">Go to Cart</a>';
}
