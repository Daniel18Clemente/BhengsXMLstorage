<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$xmlFile = 'data/products.xml';
$productsXml = simplexml_load_file($xmlFile);

$categories = [];


foreach ($productsXml->product as $product) {
    $cat = (string)$product->category;
    if (!in_array($cat, $categories)) {
        $categories[] = $cat;
    }
}
sort($categories); // Optional: Alphabetical order


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];

    if ($action === 'add') {
        $newProduct = $productsXml->addChild('product');
        $lastId = 0;
        foreach ($productsXml->product as $prod) {
            $pid = (int)$prod->id;
            if ($pid > $lastId) $lastId = $pid;
        }
        $newId = $lastId + 1;
        $newProduct->addChild('id', $newId);
        $newProduct->addChild('name', htmlspecialchars($_POST['name']));
        $newProduct->addChild('price', floatval($_POST['price']));
        $newProduct->addChild('category', htmlspecialchars($_POST['category']));
        if (isset($_POST['quantity']) && $_POST['quantity'] !== '') {
            $newProduct->addChild('quantity', intval($_POST['quantity']));
        }
        if (isset($_POST['stocks']) && $_POST['stocks'] !== '') {
            $newProduct->addChild('stocks', intval($_POST['stocks']));
        }
        $imageName = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'product_images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileTmpPath = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFileName = uniqid('prod_', true) . '.' . $fileExt;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imageName = $newFileName;
            }
        }
        if ($imageName !== '') {
            $newProduct->addChild('image', htmlspecialchars($imageName));
        }

        $productsXml->asXML($xmlFile);
        header("Location: admin_manage_prod.php");
        exit();
    } elseif ($action === 'update') {
        $updateId = $_POST['id'];
        foreach ($productsXml->product as $prod) {
            if ((string)$prod->id == $updateId) {
                $prod->name = htmlspecialchars($_POST['name']);
                $prod->price = floatval($_POST['price']);
                $prod->category = htmlspecialchars($_POST['category']);
                if (isset($prod->quantity)) {
                    $prod->quantity = intval($_POST['quantity']);
                } else if ($_POST['quantity'] !== '') {
                    $prod->addChild('quantity', intval($_POST['quantity']));
                }
                if (isset($prod->stocks)) {
                    $prod->stocks = intval($_POST['stocks']);
                } else if ($_POST['stocks'] !== '') {
                    $prod->addChild('stocks', intval($_POST['stocks']));
                }
                break;
            }
        }
        $productsXml->asXML($xmlFile);
        header("Location: admin_manage_prod.php");
        exit();
    } elseif ($action === 'delete') {
        $deleteId = $_POST['id'];
        $index = 0;
        foreach ($productsXml->product as $prod) {
            if ((string)$prod->id == $deleteId) {
                unset($productsXml->product[$index]);
                break;
            }
            $index++;
        }
        $productsXml->asXML($xmlFile);
        header("Location: admin_manage_prod.php");
        exit();
    } elseif ($action === 'add_category') {
    $categoriesFile = 'data/categories.xml'; // path to categories xml
    $newCategory = trim($_POST['new_category']);
    $categoryDescription = trim($_POST['category_description'] ?? '');

    if (!empty($newCategory)) {
        $categoriesXml = simplexml_load_file($categoriesFile);

        // Check if category exists (case-insensitive)
        $exists = false;
        foreach ($categoriesXml->category as $cat) {
            if (strtolower((string)$cat->name) === strtolower($newCategory)) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            $newCat = $categoriesXml->addChild('category');
            $newCat->addChild('name', htmlspecialchars($newCategory));
            $newCat->addChild('description', htmlspecialchars($categoryDescription));

            // Save categories.xml
            if ($categoriesXml->asXML($categoriesFile) === false) {
                echo "Error saving categories.xml";
                exit;
            }
        }

        header("Location: admin_manage_prod.php?category_added=1");
        exit();
    } else {
        echo "Category name cannot be empty.";
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Manage Products</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background-color: #fff;
            color: #212529;
        }
        .navbar {
            background-color: #e91e63;
        }
        .navbar a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }
        .navbar a:hover {
            color: #ffe6ef;
        }
        .btn-pink {
            background-color: #e91e63;
            color: white;
            border: none;
        }
        .btn-pink:hover {
            background-color: #ff80ab;
            color: #121212;
        }
        .table-sortable th {
        cursor: pointer;
        }
        .pagination {
            justify-content: center;
        }
    </style>
</head>
<body>

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Admin Panel</span>
        <div class="navbar-nav">
            <a class="nav-link text-white" href="user_management.php">Users</a>
            <a class="nav-link text-white active" href="admin.php">Dashboard</a>
            <a class="nav-link text-white active" href="transactions.php">Transactions</a>
            <a class="nav-link text-white" href="admin_manage_prod.php">Manage Products</a>
            <a class="nav-link text-white" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Manage Products</h2>

    <!-- Products Table -->
    <!-- Replace your current table with this one -->
<!-- Search and filters -->
<div class="row mb-3">
    <div class="col-md-4 mb-2">
        <input type="text" id="searchInput" class="form-control" placeholder="Search by name">
    </div>
    <div class="col-md-4 mb-2">
        <select id="categoryFilter" class="form-select">
            <option value="">All Categories</option>
            <!-- Options added by JS -->
        </select>
    </div>
    <div class="col-md-4 mb-2">
        <select id="quantityFilter" class="form-select">
            <option value="">All Quantities</option>
            <option value="low">0–10</option>
            <option value="mid">11–50</option>
            <option value="high">51+</option>
        </select>
    </div>
</div>

<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-pink me-2" data-bs-toggle="modal" data-bs-target="#addProductModal">Add Product</button>
    <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">Add Category</button>
</div>

<!-- Products Table -->
<table class="table table-bordered table-hover table-sortable" id="productsTable">
    <thead class="table-light">
    <tr>
            <th data-sort="id">ID</th>
            <th data-sort="name">Name</th>
            <th data-sort="price">Price ($)</th>
            <th data-sort="category">Category</th>
            <th data-sort="quantity">Quantity</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="productRows">
        <?php foreach ($productsXml->product as $prod): ?>
            <tr>
                <form method="post" onsubmit="return confirm('Are you sure you want to update this product?');">
                    <td><input type="text" readonly name="id" value="<?= htmlspecialchars($prod->id) ?>" class="form-control-plaintext"></td>
                    <td><input type="text" name="name" value="<?= htmlspecialchars($prod->name) ?>" class="form-control" required></td>
                    <td><input type="number" step="0.01" min="0" name="price" value="<?= htmlspecialchars($prod->price) ?>" class="form-control" required></td>
                    <td><input type="text" name="category" value="<?= htmlspecialchars($prod->category) ?>" class="form-control" required></td>
                    <td><input type="number" min="0" name="quantity" value="<?= isset($prod->quantity) ? htmlspecialchars($prod->quantity) : '' ?>" class="form-control"></td>
                    <td>
                        <input type="hidden" name="action" value="update">
                        <button type="submit" class="btn btn-pink btn-sm mb-1">Update</button>
                </form>
                <form method="post" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($prod->id) ?>">
                    <input type="hidden" name="action" value="delete">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Pagination -->
<nav>
    <ul class="pagination justify-content-center" id="pagination"></ul>

</nav>


</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const rows = Array.from(document.querySelectorAll("#productRows tr"));
    const searchInput = document.getElementById("searchInput");
    const categoryFilter = document.getElementById("categoryFilter");
    const quantityFilter = document.getElementById("quantityFilter");
    const pagination = document.getElementById("pagination");
    let currentPage = 1;
    const rowsPerPage = 5;
    let sortDirection = 1;
    let currentSortColumn = "";

    // Extract categories from rows and populate dropdown
    fetch('data/categories.xml') // or 'get_categories.php' if needed
        .then(response => response.text())
        .then(str => (new window.DOMParser()).parseFromString(str, "text/xml"))
        .then(data => {
            const categories = Array.from(data.querySelectorAll("category > name")).map(node => node.textContent.trim());
            categories.sort();

            categories.forEach(cat => {
                const option = document.createElement("option");
                option.value = cat;
                option.textContent = cat;
                categoryFilter.appendChild(option);
            });

            filterRows(); // Optional: re-filter after loading dropdown
        })
        .catch(err => console.error("Failed to load categories:", err));


    function renderTable(filteredRows) {
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        pagination.innerHTML = "";

        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement("li");
            li.classList.add("page-item");
            if (i === currentPage) {
                li.classList.add("active");
            }

            const a = document.createElement("a");
            a.classList.add("page-link");
            a.href = "#";
            a.textContent = i;
            a.addEventListener("click", function (e) {
                e.preventDefault();
                currentPage = i;
                renderTable(filteredRows);
            });

            li.appendChild(a);
            pagination.appendChild(li);
        }

        displayRows(filteredRows);
    }

    function displayRows(rowsToDisplay) {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        const visibleRows = rowsToDisplay.slice(start, end);
        const tbody = document.getElementById("productRows");
        tbody.innerHTML = "";
        visibleRows.forEach(row => tbody.appendChild(row));
    }

    function sortRows(column) {
        if (currentSortColumn === column) {
            sortDirection *= -1;
        } else {
            sortDirection = 1;
            currentSortColumn = column;
        }

        rows.sort((a, b) => {
            const aVal = a.querySelector(`input[name='${column}']`)?.value || a.cells[0].innerText;
            const bVal = b.querySelector(`input[name='${column}']`)?.value || b.cells[0].innerText;

            if (!isNaN(aVal) && !isNaN(bVal)) {
                return (parseFloat(aVal) - parseFloat(bVal)) * sortDirection;
            } else {
                return aVal.toString().localeCompare(bVal.toString()) * sortDirection;
            }
        });

        currentPage = 1;
        renderTable(rows);
    }

    function filterRows() {
        const term = searchInput.value.toLowerCase();
        const selectedCat = categoryFilter.value.toLowerCase();
        const quantityRange = quantityFilter.value;

        const filtered = rows.filter(row => {
            const name = row.querySelector("input[name='name']").value.toLowerCase();
            const cat = row.querySelector("input[name='category']").value.toLowerCase();
            const quantityVal = parseInt(row.querySelector("input[name='quantity']").value || "0");

            const matchesSearch = name.includes(term); // Only match against name now
            const matchesCategory = !selectedCat || cat === selectedCat;
            let matchesQuantity = true;

            if (quantityRange === "low") {
                matchesQuantity = quantityVal <= 10;
            } else if (quantityRange === "mid") {
                matchesQuantity = quantityVal >= 11 && quantityVal <= 50;
            } else if (quantityRange === "high") {
                matchesQuantity = quantityVal > 50;
            }

            return matchesSearch && matchesCategory && matchesQuantity;
        });

        currentPage = 1;
        renderTable(filtered);
    }


    document.querySelectorAll(".table-sortable th[data-sort]").forEach(th => {
        th.addEventListener("click", () => sortRows(th.getAttribute("data-sort")));
    });

    searchInput.addEventListener("input", filterRows);
    categoryFilter.addEventListener("change", filterRows);
    quantityFilter.addEventListener("change", filterRows);

    renderTable(rows);
});
</script>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data" onsubmit="return confirm('Add this new product?');">
        <div class="modal-header">
          <h5 class="modal-title" id="addProductLabel">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="add">
          <div class="mb-3">
            <label for="name" class="form-label">Name *</label>
            <input type="text" id="name" name="name" required class="form-control">
          </div>
          <div class="mb-3">
            <label for="price" class="form-label">Price ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required class="form-control">
          </div>
          <div class="mb-3">
            <label for="category" class="form-label">Category *</label>
            <select name="category" id="category" class="form-select" required>
    <option value="">-- Select Category --</option>
</select>

<script>
    fetch('get_categories.php')
        .then(response => response.json())
        .then(categories => {
            const select = document.getElementById('category');
            categories.forEach(cat => {
                const option = document.createElement('option');
                option.value = cat;
                option.textContent = cat;
                select.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading categories:', error));
</script>


        </div>
            <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="0" class="form-control">
          </div>
          <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" id="image" name="image" accept="image/*" class="form-control">
        </div>
        </div>
        
        <div class="modal-footer">
          <button type="submit" class="btn btn-pink">Add Product</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addCategoryLabel">Add New Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" value="add_category">
          <div class="mb-3">
            <label for="new_category" class="form-label">Category Name</label>
            <input type="text" name="new_category" id="new_category" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="category_description" class="form-label">Brief Description</label>
            <textarea name="category_description" id="category_description" class="form-control" rows="3" placeholder="Optional description..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-pink">Add Category</button>
        </div>
      </div>
    </form>
  </div>
</div>


</body>
</html>
