<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['email'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$email = $_SESSION['email'];
$cartFile = 'data/cart.xml';

if (!file_exists($cartFile)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Cart not found']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'], $_POST['quantity'])) {
    $itemId = $_POST['item_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    $xml = simplexml_load_file($cartFile);

    $found = false;
    foreach ($xml->user as $user) {
        if ((string)$user['email'] === $email) {
            foreach ($user->item as $item) {
                if ((string)$item['id'] === $itemId) {
                    $item->quantity = $quantity;
                    $found = true;
                    break 2;
                }
            }
        }
    }

    if (!$found) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Item not found']);
        exit();
    }

    if (!$xml->asXML($cartFile)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to save cart']);
        exit();
    }

    echo json_encode(['status' => 'success', 'message' => 'Quantity updated']);
    exit();

} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit();
}
