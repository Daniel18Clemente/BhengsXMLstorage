<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Load cart XML
$cartFile = 'data/cart.xml';
if (!file_exists($cartFile)) {
    die("Cart data missing.");
}
$cartXml = simplexml_load_file($cartFile);

// Find user's cart
$userCart = null;
$userCartIndex = null; // To remove cart after confirmation
foreach ($cartXml->user as $index => $user) {
    if ((string)$user['email'] === $email) {
        $userCart = $user;
        $userCartIndex = $index;
        break;
    }
}

if (!$userCart) {
    die("No cart found for user.");
}

// Load products XML
$productsFile = 'data/products.xml';
if (!file_exists($productsFile)) {
    die("Products data missing.");
}
$productsXml = simplexml_load_file($productsFile);

// Deduct quantities from products quantity
foreach ($userCart->item as $cartItem) {
    $prodId = (string)$cartItem['id'];
    $qtyOrdered = (int)$cartItem->quantity;

    // Find product in products XML
    $product = null;
    foreach ($productsXml->product as $prod) {
        if ((string)$prod->id === $prodId) {  // Use ->id (element), not attribute
            $product = $prod;
            break;
        }
    }

    if (!$product) {
        die("Product with ID $prodId not found.");
    }

    $currentQuantity = (int)$product->quantity;
    if ($qtyOrdered > $currentQuantity) {
        die("Not enough stock for product: " . htmlspecialchars($product->name));
    }

    // Deduct quantity
    $product->quantity = $currentQuantity - $qtyOrdered;
}

// Save updated products XML
$productsXml->asXML($productsFile);


// Save updated products XML
$productsXml->asXML($productsFile);

// Add confirmed order to transactions.xml
$transactionsFile = 'data/transactions.xml';

if (file_exists($transactionsFile)) {
    $transactionsXml = simplexml_load_file($transactionsFile);
} else {
    $transactionsXml = new SimpleXMLElement('<transactions></transactions>');
}

$transactionId = uniqid("txn_");
$newTransaction = $transactionsXml->addChild('transaction');
$newTransaction->addAttribute('id', $transactionId);
$newTransaction->addChild('email', $email);
$newTransaction->addChild('date', date('Y-m-d H:i:s'));

$itemsNode = $newTransaction->addChild('items');

$total = 0.0;

foreach ($userCart->item as $cartItem) {
    $prodId = (string)$cartItem['id'];
    $product = null;

    // Find product again to get category
    foreach ($productsXml->product as $prod) {
        if ((string)$prod->id === $prodId) {
            $product = $prod;
            break;
        }
    }

    if (!$product) continue; // Skip if not found (shouldn't happen)

    $itemNode = $itemsNode->addChild('item');
    $itemNode->addAttribute('id', $prodId);
    $itemNode->addChild('name', htmlspecialchars((string)$cartItem->name));
    $itemNode->addChild('category', htmlspecialchars((string)$product->category));
    $quantity = (int)$cartItem->quantity;
    $itemNode->addChild('quantity', $quantity);
    $price = (float)$cartItem->price;
    $itemNode->addChild('price', $price);

    $total += $price * $quantity;
}

$newTransaction->addChild('total', number_format($total, 2, '.', ''));

$transactionsXml->asXML($transactionsFile);

// Remove user's cart after confirming order
unset($userCart->item);
$cartXml->asXML($cartFile);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Order Confirmed</title>
    <style>
        body {
            background-color: #121212;
            color: #e91e63;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            flex-direction: column;
            text-align: center;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 6px rgba(233, 30, 99, 0.7);
        }
        a {
            margin-top: 30px;
            font-weight: 700;
            color: #fff;
            background-color: #e91e63;
            padding: 12px 30px;
            border-radius: 10px;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(233, 30, 99, 0.5);
            transition: background-color 0.3s;
        }
        a:hover {
            background-color: #ff80ab;
        }
    </style>
</head>
<body>

<h1>Order Confirmed!</h1>
<p>Thank you for your purchase.</p>
<a href="dashboard.php">Continue Shopping</a>

</body>
</html>
