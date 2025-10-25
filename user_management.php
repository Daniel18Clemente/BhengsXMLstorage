<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require 'xml_db.php';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['emailToDelete'], $_POST['adminPassword'])) {
    $emailToDelete = $_POST['emailToDelete'];
    $adminPassword = $_POST['adminPassword'];

    $correctPassword = 'admin123'; // Replace with secure logic

    if ($adminPassword === $correctPassword) {
        $user = $xmlDb->getUserByEmail($emailToDelete);
        
        if ($user && strtolower($user['role']) !== 'admin') {
            if ($xmlDb->deleteUser($emailToDelete)) {
                $message = "User $emailToDelete deleted successfully.";
            } else {
                $error = "Failed to delete user.";
            }
        } else {
            $error = "Cannot delete admin accounts.";
        }
    } else {
        $error = "Incorrect admin password.";
    }
}

// Fetch all users
$users = $xmlDb->getAllUsers();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registered Users - Admin</title>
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
        .btn-pink {
            background-color: #e91e63;
            color: white;
            border: none;
        }
        .btn-pink:hover {
            background-color: #ff80ab;
            color: #121212;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg mb-4">
    <div class="container-fluid">
        <span class="navbar-brand text-white fw-bold">Admin Panel</span>
        <div class="navbar-nav">
            <a class="nav-link text-white active" href="user_management.php">Users</a>
            <a class="nav-link text-white" href="admin.php">Dashboard</a>
            <a class="nav-link text-white active" href="transactions.php">Transactions</a>
            <a class="nav-link text-white" href="admin_manage_prod.php">Manage Products</a>
            <a class="nav-link text-white" href="logout.php">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Registered Users</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
            <td>
                <?php if (strtolower($user['role']) !== 'admin'): ?>
                    <button class="btn btn-danger btn-sm" 
                            data-email="<?= htmlspecialchars($user['email']) ?>" 
                            data-bs-toggle="modal" 
                            data-bs-target="#confirmDeleteModal">
                        Delete
                    </button>
                <?php else: ?>
                    <span class="text-muted">Can't be deleted</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

        </table>
    </div>
</div>

<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Enter admin password to confirm deletion of <strong id="userEmailDisplay"></strong>.</p>
        <form id="deleteUserForm" method="POST">
            <input type="hidden" name="emailToDelete" id="emailToDelete">
            <div class="mb-3">
                <label for="adminPassword" class="form-label">Admin Password</label>
                <input type="password" class="form-control" id="adminPassword" name="adminPassword" required>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="deleteUserForm" class="btn btn-danger">Confirm Delete</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const deleteButtons = document.querySelectorAll('button[data-bs-target="#confirmDeleteModal"]');
    const userEmailDisplay = document.getElementById('userEmailDisplay');
    const emailToDeleteInput = document.getElementById('emailToDelete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', () => {
            const userEmail = button.getAttribute('data-email');
            userEmailDisplay.textContent = userEmail;
            emailToDeleteInput.value = userEmail;
        });
    });
});
</script>
<script src="assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
