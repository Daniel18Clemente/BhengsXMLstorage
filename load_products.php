<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'user') {
    http_response_code(403);
    exit();
}

// Inline CSS for consistent image size & cropping
echo "<style>
.card-img-top {
    width: calc(100% - 16px); /* full width minus left+right margin */
    height: 200px;
    object-fit: cover;
    display: block;
    margin: 8px;
}
</style>";


$start = isset($_GET['start']) ? (int)$_GET['start'] : 0;
$limit = 6;
$shown = 0;
$skipped = 0;
$selectedCategory = isset($_GET['cat']) ? $_GET['cat'] : '';

// Get exclude IDs from query string and convert to array
$excludeIds = [];
if (isset($_GET['exclude']) && !empty($_GET['exclude'])) {
    $excludeIds = explode(',', $_GET['exclude']);
}

$products = simplexml_load_file("data/products.xml");

foreach ($products->product as $p) {
    $pid = (string)$p->id;

    // Skip products not in the selected category
    if ($selectedCategory !== '' && (string)$p->category !== $selectedCategory) {
        continue;
    }

    // Skip products already loaded (excluded)
    if (in_array($pid, $excludeIds)) {
        continue;
    }

    // Skip products to implement pagination start offset
    if ($skipped < $start) {
        $skipped++;
        continue;
    }

    // Stop if limit reached
    if ($shown >= $limit) break;

    $stock = isset($p->quantity) ? (int)$p->quantity : 0;
 $image = isset($p->image) ? "product_images/" . (string)$p->image : 'images/default.jpg';



    echo "
     <div class='col-md-4 mb-4 product-card' data-id='" . htmlspecialchars($pid) . "'>
        <div class='card h-100'>
            <div class='watermarked-img-container'>
                <img src='" . htmlspecialchars($image) . "' class='card-img-top' alt='" . htmlspecialchars($p->name) . "'>
                <div class='watermark-text'>Bheng's</div>
            </div>
            <div class='card-body d-flex flex-column'>
                <h5 class='card-title'>" . htmlspecialchars($p->name) . "</h5>
                <p class='card-text'>Price: ₱" . number_format((float)$p->price, 2) . "</p>
                <p class='card-text'>Stock: " . $stock . "</p>
                <form method='post' action='add_to_cart.php' class='mt-auto'>
                    <input type='hidden' name='id' value='" . htmlspecialchars($pid) . "'>
                    <input type='hidden' name='name' value='" . htmlspecialchars($p->name) . "'>
                    <input type='hidden' name='price' value='" . htmlspecialchars($p->price) . "'>
                    <div class='quantity-total-container mb-2'>
                        <div class='quantity-controls'>
                            <button type='button' class='btn btn-outline-dark btn-sm quantity-btn' data-action='decrease' data-stock='" . $stock . "' data-price='" . htmlspecialchars($p->price) . "'>-</button>
                            <input type='number' min='1' max='" . $stock . "' name='quantity' value='1' class='form-control quantity-input' style='width: 70px; text-align:center;' required>
                            <button type='button' class='btn btn-outline-dark btn-sm quantity-btn' data-action='increase' data-stock='" . $stock . "' data-price='" . htmlspecialchars($p->price) . "'>+</button>
                        </div>
                        <div class='total-price-container'>
                            Total: ₱<span class='total-price'>" . number_format((float)$p->price, 2) . "</span>
                        </div>
                    </div>
                    <button type='submit' class='btn btn-success' " . ($stock == 0 ? "disabled" : "") . ">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>";
    $shown++;
}
?>
