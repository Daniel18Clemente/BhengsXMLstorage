<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$quantityToAdd = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
if ($quantityToAdd < 1) {
    $quantityToAdd = 1;
}

$cartFile = 'data/cart.xml';

// Create the cart file if it doesn't exist
if (!file_exists($cartFile)) {
    $cart = new SimpleXMLElement('<cart></cart>');
    $cart->asXML($cartFile);
}

$cart = simplexml_load_file($cartFile);

// Find or create user node
$user = null;
foreach ($cart->user as $u) {
    if ((string)$u['email'] === $email) {
        $user = $u;
        break;
    }
}
if (!$user) {
    $user = $cart->addChild('user');
    $user->addAttribute('email', $email);
}

// Check if item exists, if so, increment quantity
$found = false;
foreach ($user->item as $item) {
    if ((string)$item['id'] === $id) {
        $item->quantity = (int)$item->quantity + $quantityToAdd;
        $found = true;
        break;
    }
}

// If item doesn't exist, add it
if (!$found) {
    $item = $user->addChild('item');
    $item->addAttribute('id', $id);
    $item->addChild('name', $name);
    $item->addChild('price', $price);
    $item->addChild('quantity', $quantityToAdd);
}

// Save XML and redirect back to dashboard
$cart->asXML($cartFile);

header("Location: dashboard.php?cat=" . urlencode($_GET['cat'] ?? ''));
exit();
