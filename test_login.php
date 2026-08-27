<?php
// test_login.php - Check database and password
require_once 'config/database.php';

echo "<h1>🔍 Login Verification</h1>";

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected!<br><br>";
    
    // Show all users
    $stmt = $db->query("SELECT UserID, Username, Email, Role, Status, PasswordHash FROM Users");
    $users = $stmt->fetchAll();
    
    echo "<h2>Users in Database:</h2>";
    if (count($users) > 0) {
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Password Hash (first 30 chars)</th></tr>";
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['UserID'] . "</td>";
            echo "<td>" . $user['Username'] . "</td>";
            echo "<td>" . $user['Email'] . "</td>";
            echo "<td>" . $user['Role'] . "</td>";
            echo "<td>" . $user['Status'] . "</td>";
            echo "<td style='font-size:11px;'>" . substr($user['PasswordHash'], 0, 30) . "...</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ No users found!<br>";
    }
    
    // Test specific login
    echo "<br><h2>Testing Login for admin@hms.com</h2>";
    $email = 'admin@hms.com';
    $password = 'Admin@123';
    
    $stmt = $db->prepare("SELECT * FROM Users WHERE Email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ User found!<br>";
        echo "Email: " . $user['Email'] . "<br>";
        echo "Status: " . $user['Status'] . "<br>";
        
        if (password_verify($password, $user['PasswordHash'])) {
            echo "✅✅✅ PASSWORD IS CORRECT! You can login! ✅✅✅";
        } else {
            echo "❌ PASSWORD IS WRONG!<br>";
            echo "Trying: " . $password . "<br>";
            
            // Generate new hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            echo "<br>Copy this SQL to fix the password:<br>";
            echo "<code style='background:#f0f0f0;padding:10px;display:block;'>";
            echo "UPDATE Users SET PasswordHash = '" . $newHash . "' WHERE Email = 'admin@hms.com';";
            echo "</code>";
        }
    } else {
        echo "❌ User NOT found with email: " . $email . "<br>";
        echo "Try using: admin@hrms.com (if you used that instead)";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>