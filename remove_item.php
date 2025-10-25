<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$itemId = $_POST['item_id'] ?? null;

if (!$itemId) {
    header("Location: cart.php");
    exit();
}

$cartFile = 'data/cart.xml';

if (!file_exists($cartFile)) {
    die("Cart file missing.");
}

// Load XML with DOMDocument instead of SimpleXML for removal
$dom = new DOMDocument();
$dom->preserveWhiteSpace = false;
$dom->formatOutput = true;
$dom->load($cartFile);

// Find user node by email
$xpath = new DOMXPath($dom);
$userNodes = $xpath->query("//user[@email='$email']");

if ($userNodes->length === 0) {
    // User not found
    header("Location: cart.php");
    exit();
}

$userNode = $userNodes->item(0);

// Find item node by id inside user node
$itemNodes = $xpath->query("item[@id='$itemId']", $userNode);

if ($itemNodes->length > 0) {
    $itemNode = $itemNodes->item(0);
    $userNode->removeChild($itemNode);
    $dom->save($cartFile);
}

header("Location: cart.php");
exit();
