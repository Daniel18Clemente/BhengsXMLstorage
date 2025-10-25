    <?php
    session_start();
    if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
        exit();
    }

    $ordersFile = 'data/transactions.xml';
    $ordersXml = simplexml_load_file($ordersFile) or die("Failed to load orders data.");

    $transactions = [];
    foreach ($ordersXml->transaction as $order) {
        $transactions[] = $order;
    }
    $transactions = array_reverse($transactions);

    // Handle search
    $search = $_GET['search'] ?? '';
    if ($search !== '') {
        $transactions = array_filter($transactions, function ($order) use ($search) {
            $email = strtolower((string)$order->email);
            $orderId = strtolower((string)($order['id'] ?? ''));
            return strpos($email, strtolower($search)) !== false || strpos($orderId, strtolower($search)) !== false;
        });
    }

    // Handle sorting and category filter
    $sort = $_GET['sort'] ?? '';
    $categoryFilter = $_GET['category'] ?? '';

    // Filter by category if set
    if ($categoryFilter !== '') {
        $transactions = array_filter($transactions, function ($order) use ($categoryFilter) {
            foreach ($order->items->item as $item) {
                if (strtolower((string)$item->category) === strtolower($categoryFilter)) {
                    return true;
                }
            }
            return false;
        });
    }

    // Sort by date
    if ($sort === 'date_asc') {
        usort($transactions, fn($a, $b) => strtotime($a->date) <=> strtotime($b->date));
    } elseif ($sort === 'date_desc') {
        usort($transactions, fn($a, $b) => strtotime($b->date) <=> strtotime($a->date));
    }


    // Pagination
    $perPage = 10;
    $total = count($transactions);
    $totalPages = ceil($total / $perPage);
    $page = isset($_GET['page']) ? max(1, min($totalPages, (int)$_GET['page'])) : 1;
    $offset = ($page - 1) * $perPage;
    $paginated = array_slice($transactions, $offset, $perPage);
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Transactions - Admin Panel</title>
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .navbar {
                background-color: #e91e63;
            }
            .navbar a {
                color: white !important;
                margin-right: 20px;
            }
            .navbar a:hover {
                color: #ffe6ef !important;
            }
            .table-container {
                margin-top: 30px;
            }
        </style>
    </head>
    <body>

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

    <div class="container table-container">
        <h2 class="mb-3">All Transactions</h2>

        <!-- Search, Sort, and Filter -->
        <form method="get" class="mb-4 row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by email or order ID..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="">Sort by Date</option>
                    <option value="date_asc" <?= ($sort === 'date_asc') ? 'selected' : '' ?>>Oldest First</option>
                    <option value="date_desc" <?= ($sort === 'date_desc') ? 'selected' : '' ?>>Newest First</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php
                    $allCategories = [];
                    foreach ($transactions as $t) {
                        foreach ($t->items->item as $item) {
                            $allCategories[] = (string)$item->category;
                        }
                    }
                    foreach (array_unique($allCategories) as $cat):
                    ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= ($categoryFilter === $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-pink w-100">Apply</button>
            </div>
        </form>
        <a href="print_transactions.php" target="_blank" class="btn btn-pink mb-3">
            🖨️ Print All Transactions
        </a>


        <?php if (count($paginated) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>User Email</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Categories</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paginated as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($order->email) ?></td>
                        <td><?= htmlspecialchars($order->date) ?></td>
                        <td>
                            <ul class="mb-0">
                                <?php foreach ($order->items->item as $item): ?>
                                    <li><?= htmlspecialchars($item->name) ?> - Qty: <?= (int)$item->quantity ?> @ ₱<?= number_format((float)$item->price, 2) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td>
                            <?php
                            $categories = [];
                            foreach ($order->items->item as $item) {
                                $categories[] = htmlspecialchars($item->category);
                            }
                            $uniqueCategories = array_unique($categories);
                            echo implode(', ', $uniqueCategories);
                            ?>
                        </td>
                        <td>₱<?= number_format((float)$order->total, 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination Controls -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?<?= http_build_query([
                            'search' => $search,
                            'sort' => $sort,
                            'category' => $categoryFilter,
                            'page' => $i
                        ]) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

        <?php else: ?>
            <p class="text-muted text-center">No transactions found.</p>
        <?php endif; ?>
    </div>

    </body>
    </html>
