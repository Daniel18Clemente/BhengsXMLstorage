<?php
header('Content-Type: application/json');

$term = strtolower(trim($_GET['q'] ?? ''));

if ($term === '') {
    echo json_encode([]);
    exit;
}

$products = simplexml_load_file("data/products.xml");
$suggestions = [];

foreach ($products->product as $p) {
    $name = (string)$p->name;
    $id = (string)$p->id;
    if (stripos($name, $term) !== false) {
        $suggestions[] = ['id' => $id, 'name' => $name];
    }
}

echo json_encode(array_slice($suggestions, 0, 8)); // Limit to 8 suggestions
