<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['email'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if (!isset($_POST['item_id'])) {
    echo json_encode(['success' => false, 'message' => 'No item specified']);
    exit();
}

$email = $_SESSION['email'];
$itemId = $_POST['item_id'];
$cartFile = 'data/cart.xml';

if (!file_exists($cartFile)) {
    echo json_encode(['success' => false, 'message' => 'Cart file missing']);
    exit();
}

$xml = simplexml_load_file($cartFile);
$userCart = null;
foreach ($xml->user as $user) {
    if ((string)$user['email'] === $email) {
        $userCart = $user;
        break;
    }
}

if (!$userCart) {
    echo json_encode(['success' => false, 'message' => 'User cart not found']);
    exit();
}

// Find and remove item by id attribute
$found = false;
for ($i = 0; $i < count($userCart->item); $i++) {
    if ((string)$userCart->item[$i]['id'] === $itemId) {
        // Remove entire <item> node
        unset($userCart->item[$i]);
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
    exit();
}

// Save XML back to file
if ($xml->asXML($cartFile)) {
    echo json_encode(['success' => true, 'message' => 'Item removed']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save cart']);
}

exit();
?>
