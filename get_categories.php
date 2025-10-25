<?php
$xml = simplexml_load_file('data/categories.xml'); // path to your XML file
$categories = [];

foreach ($xml->category as $cat) {
    $categories[] = (string) $cat->name;
}

header('Content-Type: application/json');
echo json_encode($categories);
?>
