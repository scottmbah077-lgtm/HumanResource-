<?php
// check_db.php - Check database contents
require_once 'config/database.php';

echo "<h1>Database Check</h1>";

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected successfully!<br><br>";
    
    // Check if Users table exists
    $stmt = $db->query("SHOW TABLES LIKE 'Users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Users table exists<br><br>";
    } else {
        echo "❌ Users table does NOT exist!<br>";
        echo "You need to create the tables first.<br><br>";
    }
    
    // Get all users
    $stmt = $db->query("SELECT * FROM Users");
    $users = $stmt->fetchAll();
    
    if (count($users) > 0) {
        echo "<h2>Users in Database:</h2>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['UserID'] . "</td>";
            echo "<td>" . $user['Username'] . "</td>";
            echo "<td>" . $user['Email'] . "</td>";
            echo "<td>" . $user['Role'] . "</td>";
            echo "<td>" . $user['Status'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No users found in database!<br>";
        echo "You need to insert the admin user.<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>