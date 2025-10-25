<?php
// reset_admin_password.php - Reset admin password
require 'xml_db.php';

$email = 'admin@example.com';
$newPassword = 'admin123';

// Reset the admin password
if ($xmlDb->updateUserPassword($email, $newPassword)) {
    echo "✅ Admin password reset successfully!<br>";
    echo "Email: admin@example.com<br>";
    echo "Password: admin123<br>";
} else {
    echo "❌ Failed to reset admin password<br>";
}

// Test login
echo "<br>Testing login...<br>";
$user = $xmlDb->getUserByEmail($email);
if ($user && password_verify($newPassword, $user['password'])) {
    echo "✅ Login test successful!<br>";
} else {
    echo "❌ Login test failed<br>";
}

echo "<br><a href='login.php'>Go to Login Page</a>";
?>
