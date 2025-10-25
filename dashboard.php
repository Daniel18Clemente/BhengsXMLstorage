<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Dashboard</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">

    <script>
    document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('quantity-btn')) return;

    const button = e.target;
    const action = button.getAttribute('data-action');
    const input = button.closest('.quantity-controls').querySelector('.quantity-input');
    const stock = parseInt(button.getAttribute('data-stock')) || 0;
    const price = parseFloat(button.getAttribute('data-price')) || 0;
    let val = parseInt(input.value) || 1;

    if (action === 'increase' && val < stock) {
        input.value = val + 1;
    } else if (action === 'decrease' && val > 1) {
        input.value = val - 1;
    }

    // Update total price
    const totalPriceElem = button.closest('.quantity-total-container').querySelector('.total-price');
    totalPriceElem.textContent = (price * input.value).toFixed(2);
    });
    </script>


</head>

<body>
    <div class="container mt-5">
        <nav class="navbar navbar-expand-lg mb-4" style="background-color: #e91e63;">
            <div class="container-fluid">
                <span class="navbar-brand text-white fw-bold">User Dashboard</span>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser"
                    aria-controls="navbarUser" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-between" id="navbarUser">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="cart.php">🛒 View Cart</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="order_history.php">📜 Order History</a>
                        </li>
                    </ul>
                    <span class="navbar-text me-3 text-white">
                        Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?>!
                    </span>
                    <a href="logout.php" class="btn btn-light">Logout</a>
                </div>
            </div>
        </nav>



       <div class="pink-box">
    <?php
    $categories = simplexml_load_file("data/categories.xml");

    echo "<h4 class='mb-4'>Select Category</h4>";

    // ✅ Search input (outside the form, with suggestions container)
    echo '
    <div class="mb-3 position-relative input-clearable">
    <input type="text" class="form-control" id="searchInput" placeholder="Search for products...">
    <span class="clear-icon" id="clearSearch">&times;</span>
    <div id="suggestions" class="list-group position-absolute w-100 z-3"></div>
    </div>



    ';

    // ✅ Category filter dropdown
    echo "<form method='get' class='mb-4'>";
    echo "<select name='cat' class='form-select' onchange='this.form.submit()'>";
    echo "<option value=''>-- All Products --</option>";
    foreach ($categories->category as $cat) {
        $selected = (isset($_GET['cat']) && $_GET['cat'] == (string)$cat->name) ? "selected" : "";
        echo "<option value='" . htmlspecialchars($cat->name) . "' $selected>" . htmlspecialchars($cat->name) . "</option>";
    }
    echo "</select>";
    echo "</form>";

    // ✅ Category title
    $selectedCategory = isset($_GET['cat']) ? $_GET['cat'] : '';
    if ($selectedCategory) {
    echo "<div class='text-center mt-4 mb-4'>";
    echo "<h4 class='text-white mb-1'>" . htmlspecialchars($selectedCategory) . "</h4>";

    // Display category description from categories.xml
    foreach ($categories->category as $cat) {
        if ((string)$cat->name === $selectedCategory && !empty($cat->description)) {
            echo "<p class='text-light' style='font-size: 0.9rem;'>" . htmlspecialchars($cat->description) . "</p>";
            break;
        }
    }

    echo "</div>";
} else {
    echo "<h4 class='mt-4 mb-3'>All Products</h4>";
}



    // ✅ Product list
    echo "<div class='row' id='product-list'>";
    include 'load_products.php'; // Load initial products
    echo "</div>";

    // ✅ Check total products for this category
    $products = simplexml_load_file("data/products.xml");
    $totalCount = 0;
    foreach ($products->product as $p) {
        if ($selectedCategory === '' || (string)$p->category === $selectedCategory) {
            $totalCount++;
        }
    }

    // ✅ Load More / View Less Buttons
    if ($totalCount > 6) {
        echo "<div class='text-center mt-4'>
            <button id='loadMoreBtn' class='btn btn-pink' data-start='6' data-cat='" . htmlspecialchars($selectedCategory) . "'>View More</button>
            <button id='viewLessBtn' class='btn btn-secondary mt-2 d-none'>View Less</button>
        </div>";
    }
    ?>
</div>

        </div>
    </div>

    <!-- Stock Warning Modal -->
    <div class="modal fade" id="stockWarningModal" tabindex="-1" aria-labelledby="stockWarningModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-warning text-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="stockWarningModalLabel">Stock Limit Reached</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ⚠ You’ve selected more than the available stock. Please reduce the quantity.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Okay</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    const catSelect = document.querySelector('select[name="cat"]');
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const viewLessBtn = document.getElementById('viewLessBtn');
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearch');

    searchInput.addEventListener('input', () => {
    clearBtn.style.display = searchInput.value.length > 0 ? 'block' : 'none';
    });

    clearBtn.addEventListener('click', () => {
    searchInput.value = '';
    clearBtn.style.display = 'none';
    searchInput.dispatchEvent(new Event('input')); // Trigger input event to reset product list
    });


    if (catSelect && loadMoreBtn && viewLessBtn) {
        // Reset buttons on page load based on selected category
        const selectedCat = catSelect.value || '';

        loadMoreBtn.setAttribute('data-start', '6');
        loadMoreBtn.setAttribute('data-cat', selectedCat);
        loadMoreBtn.disabled = false;
        loadMoreBtn.textContent = 'View More';

        viewLessBtn.classList.add('d-none');
    }
});

        // Quantity + total price logic (unchanged)
        document.querySelectorAll('form').forEach(form => {
            const quantityInput = form.querySelector('.quantity-input');
            const btnIncrease = form.querySelector('button[data-action="increase"]');
            const btnDecrease = form.querySelector('button[data-action="decrease"]');
            const totalPriceSpan = form.querySelector('.total-price');
            const addToCartBtn = form.querySelector('button[type="submit"]');
            const priceInput = form.querySelector('input[name="price"]');
            if (!priceInput || !btnIncrease || !btnDecrease || !quantityInput || !totalPriceSpan || !addToCartBtn) return;

            const price = parseFloat(priceInput.value);
            const stock = parseInt(btnIncrease.getAttribute('data-stock'));
            const modalElement = document.getElementById('stockWarningModal');
            const modal = new bootstrap.Modal(modalElement);

            function updateTotal() {
                let qty = parseInt(quantityInput.value) || 1;

                if (qty > stock) {
                    modal.show();
                    quantityInput.value = stock;
                    qty = stock;
                    addToCartBtn.disabled = false;
                } else if (qty < 1) {
                    addToCartBtn.disabled = true;
                } else {
                    addToCartBtn.disabled = false;
                }

                totalPriceSpan.textContent = (qty * price).toFixed(2);
            }

            btnIncrease.addEventListener('click', () => {
                let currentVal = parseInt(quantityInput.value) || 1;
                if (currentVal < stock) {
                    quantityInput.value = currentVal + 1;
                    updateTotal();
                } else {
                    modal.show();
                }
            });

            btnDecrease.addEventListener('click', () => {
                let currentVal = parseInt(quantityInput.value) || 1;
                if (currentVal > 1) {
                    quantityInput.value = currentVal - 1;
                    updateTotal();
                }
            });

            quantityInput.addEventListener('input', () => {
                quantityInput.value = quantityInput.value.replace(/\D/g, '');
                updateTotal();
            });

            updateTotal();
        });

        // Load More Button Logic
        document.getElementById('loadMoreBtn')?.addEventListener('click', function () {
            const btn = this;
            const start = btn.getAttribute('data-start');
            const cat = btn.getAttribute('data-cat');
            const productList = document.getElementById('product-list');

            fetch(`load_products.php?start=${start}&cat=${encodeURIComponent(cat)}`)
                .then(response => response.text())
                .then(html => {
                    productList.insertAdjacentHTML('beforeend', html);
                    const newStart = parseInt(start) + 6;
                    btn.setAttribute('data-start', newStart);
                })
                .catch(error => {
                    console.error('Error loading more products:', error);
                });
        });
      const loadMoreBtn = document.getElementById('loadMoreBtn');
const viewLessBtn = document.getElementById('viewLessBtn');
const productList = document.getElementById('product-list');

loadMoreBtn?.addEventListener('click', () => {
    const existingProductIds = Array.from(document.querySelectorAll('.product-card'))
        .map(card => card.getAttribute('data-id'))
        .filter(id => id !== null);

    const start = loadMoreBtn.getAttribute('data-start');
    const cat = loadMoreBtn.getAttribute('data-cat');
    const excludeParam = existingProductIds.join(',');

    fetch(`load_products.php?start=${start}&cat=${encodeURIComponent(cat)}&exclude=${encodeURIComponent(excludeParam)}`)
        .then(response => response.text())
        .then(html => {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            const newCards = tempDiv.querySelectorAll('.product-card');

            if (newCards.length === 0) {
                console.log('No new products loaded');
                loadMoreBtn.disabled = true;
                loadMoreBtn.textContent = 'No More Products';
                return;
            }

            newCards.forEach(card => {
                card.classList.add('extra-product');  // Mark as extra product
                productList.appendChild(card);
            });

            const newStart = parseInt(start, 10) + newCards.length;
            loadMoreBtn.setAttribute('data-start', newStart);

            viewLessBtn?.classList.remove('d-none');
            loadMoreBtn.disabled = false;
            loadMoreBtn.textContent = 'View More';

            // Disable "Load More" if fewer products returned than requested (e.g. 6)
            if (newCards.length < 6) {
                loadMoreBtn.disabled = true;
                loadMoreBtn.textContent = 'No More Products';
            }
        })
        .catch(err => {
            console.error('Error loading more products:', err);
        });
});


viewLessBtn?.addEventListener('click', () => {
    const cat = loadMoreBtn?.getAttribute('data-cat') || '';

    // Fetch the first 6 products again
    fetch(`load_products.php?start=0&cat=${encodeURIComponent(cat)}`)
        .then(response => response.text())
        .then(html => {
            // Replace product list content
            productList.innerHTML = html;

            // Reset View More button
            loadMoreBtn?.setAttribute('data-start', '6');
            loadMoreBtn.disabled = false;
            loadMoreBtn.textContent = 'View More';

            // Hide View Less button
            viewLessBtn.classList.add('d-none');

            // Scroll to product list
            productList.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(error => {
            console.error('Error resetting products:', error);
        });
});
const searchInput = document.getElementById('searchInput');
const suggestionsBox = document.getElementById('suggestions');

searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim();
    if (query.length === 0) {
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
        return;
    }

    fetch(`search_suggestions.php?q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            if (data.length === 0) {
                suggestionsBox.innerHTML = '<div class="list-group-item disabled">No suggestions found</div>';
                suggestionsBox.style.display = 'block';
                return;
            }

           suggestionsBox.innerHTML = data.map(item =>
                `<div class="list-group-item suggestion-item" data-name="${item.name}">${item.name}</div>`
            ).join('');

            suggestionsBox.style.display = 'block';

            document.querySelectorAll('.suggestion-item').forEach(item => {
                item.addEventListener('click', () => {
                    const selectedName = item.getAttribute('data-name');
                    searchInput.value = selectedName;
                    suggestionsBox.innerHTML = '';
                    suggestionsBox.style.display = 'none';

                    // Automatically trigger the product search
                    fetch(`search_products.php?q=${encodeURIComponent(selectedName)}`)
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('product-list').innerHTML = html;

                            // Hide "Load More" and "View Less"
                            const loadMoreBtn = document.getElementById('loadMoreBtn');
                            const viewLessBtn = document.getElementById('viewLessBtn');
                            if(loadMoreBtn) loadMoreBtn.style.display = 'none';
                            if(viewLessBtn) viewLessBtn.style.display = 'none';
                        })
                        .catch(err => {
                            console.error('Error fetching search products:', err);
                        });
                });
            });
        })
        .catch(() => {
            suggestionsBox.innerHTML = '';
            suggestionsBox.style.display = 'none';
        });
});

// Hide suggestions if clicked outside
document.addEventListener('click', (e) => {
    if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
    }
});

document.getElementById('searchInput')?.addEventListener('input', function () {
    const query = this.value.trim();

    if (query.length === 0) {
        // If search empty, reload default products (first 6 or category filter)
        const cat = new URLSearchParams(window.location.search).get('cat') || '';
        fetch(`load_products.php?start=0&cat=${encodeURIComponent(cat)}`)
            .then(res => res.text())
            .then(html => {
                document.getElementById('product-list').innerHTML = html;
                // Reset load more button data and visibility
                const loadMoreBtn = document.getElementById('loadMoreBtn');
                const viewLessBtn = document.getElementById('viewLessBtn');
                if(loadMoreBtn) {
                    loadMoreBtn.setAttribute('data-start', '6');
                    loadMoreBtn.setAttribute('data-cat', cat);
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.textContent = 'View More';
                }
                if(viewLessBtn) viewLessBtn.classList.add('d-none');
            });
        return;
    }

    // Fetch filtered products by search query
    fetch(`search_products.php?q=${encodeURIComponent(query)}`)
        .then(res => res.text())
        .then(html => {
            document.getElementById('product-list').innerHTML = html;

            // Hide "Load More" and "View Less" because filtered result is limited
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const viewLessBtn = document.getElementById('viewLessBtn');
            if(loadMoreBtn) loadMoreBtn.style.display = 'none';
            if(viewLessBtn) viewLessBtn.style.display = 'none';
        })
        .catch(err => {
            console.error('Error fetching search products:', err);
        });
});


    </script>
    
    
</body>
</html>
