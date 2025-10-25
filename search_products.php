<?php
echo "<style>
.card-img-top {
    width: calc(100% - 16px);
    height: 200px;
    object-fit: cover;
    display: block;
    margin: 8px;
}
</style>";

$q = strtolower(trim($_GET['q'] ?? ''));

if ($q === '') {
    echo '';
    exit;
}

$products = simplexml_load_file("data/products.xml");

$filteredProducts = [];

foreach ($products->product as $p) {
    $nameStr = (string)$p->name;
    if (stripos($nameStr, $q) !== false) {
        $filteredProducts[] = $p;
    }
}

foreach ($filteredProducts as $p) {
    $id = htmlspecialchars((string)$p->id);
    $name = htmlspecialchars((string)$p->name);
    $price = (float)$p->price;
    $stock = isset($p->quantity) ? (int)$p->quantity : 0;
    $category = htmlspecialchars((string)$p->category);
    $image = isset($p->image) ? "product_images/" . (string)$p->image : 'images/default.jpg';

    echo "
    <div class='col-md-4 mb-4 product-card' data-id='{$id}'>
        <div class='card h-100'>
            <div class='watermarked-img-container'>
                <img src='" . htmlspecialchars($image) . "' class='card-img-top' alt='" . htmlspecialchars($p->name) . "'>
                <div class='watermark-text'>Bheng's</div>
            </div>
            <div class='card-body d-flex flex-column'>
                <h5 class='card-title'>{$name}</h5>
                <p class='card-text'>Category: {$category}</p>
                <p class='card-text'>Price: ₱" . number_format($price, 2) . "</p>
                <p class='card-text'>Stock: {$stock}</p>
                <form method='post' action='add_to_cart.php' class='mt-auto'>
                    <input type='hidden' name='id' value='{$id}'>
                    <input type='hidden' name='name' value='{$name}'>
                    <input type='hidden' name='price' value='{$price}'>
                    <div class='quantity-total-container mb-2'>
                        <div class='quantity-controls d-flex gap-2 align-items-center'>
                            <button type='button' class='btn btn-outline-dark btn-sm quantity-btn' data-action='decrease' data-stock='{$stock}' data-price='{$price}'>-</button>
                            <input type='number' min='1' max='{$stock}' name='quantity' value='1' class='form-control quantity-input' style='width: 70px; text-align:center;' required>
                            <button type='button' class='btn btn-outline-dark btn-sm quantity-btn' data-action='increase' data-stock='{$stock}' data-price='{$price}'>+</button>
                        </div>
                        <div class='total-price-container mt-1'>
                            Total: ₱<span class='total-price'>" . number_format($price, 2) . "</span>
                        </div>
                    </div>
                    <button type='submit' class='btn btn-success' " . ($stock == 0 ? "disabled" : "") . ">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>";
}

// Add JS for quantity buttons after product cards
echo <<<JS
<script>
document.querySelectorAll('.quantity-btn').forEach(button => {
  button.addEventListener('click', function() {
    const action = this.getAttribute('data-action');
    const input = this.parentElement.querySelector('.quantity-input');
    const stock = parseInt(this.getAttribute('data-stock'));
    let val = parseInt(input.value) || 1;
    if (action === 'increase' && val < stock) {
      input.value = val + 1;
    } else if (action === 'decrease' && val > 1) {
      input.value = val - 1;
    }
    // Update total price
    const price = parseFloat(this.getAttribute('data-price'));
    const totalPriceElem = this.closest('.quantity-total-container').querySelector('.total-price');
    totalPriceElem.textContent = (price * input.value).toFixed(2);
  });
});
</script>
JS;
?>
