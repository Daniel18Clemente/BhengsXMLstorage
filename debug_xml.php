<?php
// debug_xml.php - Debug XML database issues
echo "Testing XML Database...<br><br>";

// Check if data folder exists
if (!file_exists('data')) {
    echo "❌ Data folder doesn't exist!<br>";
    if (mkdir('data', 0755, true)) {
        echo "✅ Created data folder<br>";
    } else {
        echo "❌ Failed to create data folder<br>";
    }
} else {
    echo "✅ Data folder exists<br>";
}

// Check if data folder is writable
if (is_writable('data')) {
    echo "✅ Data folder is writable<br>";
} else {
    echo "❌ Data folder is NOT writable<br>";
}

// Try to create XML database
try {
    require 'xml_db.php';
    echo "✅ XML database class loaded<br>";
    
    // Try to create admin user
    $result = $xmlDb->createUser('admin@example.com', 'admin123', 'admin');
    if ($result) {
        echo "✅ Admin user created successfully<br>";
    } else {
        echo "❌ Failed to create admin user<br>";
    }
    
    // List all users
    $users = $xmlDb->getAllUsers();
    echo "<br>Users in database:<br>";
    foreach ($users as $user) {
        echo "Email: " . $user['email'] . " | Role: " . $user['role'] . "<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Check if users.xml exists
if (file_exists('data/users.xml')) {
    echo "<br>✅ users.xml exists<br>";
    echo "File size: " . filesize('data/users.xml') . " bytes<br>";
} else {
    echo "<br>❌ users.xml does NOT exist<br>";
}
?>
