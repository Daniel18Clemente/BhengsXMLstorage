<?php
// create_admin.php - Create admin user in XML database
require 'xml_db.php';

// Create admin user
$email = 'admin@example.com';
$password = 'admin123';

// Check if admin already exists
if ($xmlDb->getUserByEmail($email)) {
    echo "Admin user already exists!<br>";
} else {
    // Create admin user
    if ($xmlDb->createUser($email, $password, 'admin')) {
        echo "Admin user created successfully!<br>";
        echo "Email: admin@example.com<br>";
        echo "Password: admin123<br>";
    } else {
        echo "Failed to create admin user.<br>";
    }
}

// Show all users
echo "<br>All users in database:<br>";
$users = $xmlDb->getAllUsers();
foreach ($users as $user) {
    echo "Email: " . $user['email'] . " | Role: " . $user['role'] . "<br>";
}
?>
