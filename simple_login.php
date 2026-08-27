<?php
// simple_login.php - Simple test login
require_once 'config/database.php';

$email = 'admin@hrms.com';
$password = 'Admin@123';

echo "<h1>Simple Login Test</h1>";

try {
    $db = Database::getInstance()->getConnection();
    
    echo "Testing: " . $email . " / " . $password . "<br><br>";
    
    // Get user
    $stmt = $db->prepare("SELECT * FROM Users WHERE Email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "✅ User found!<br>";
        echo "Email: " . $user['Email'] . "<br>";
        echo "Password Hash: " . $user['PasswordHash'] . "<br><br>";
        
        // Test password verification
        if (password_verify($password, $user['PasswordHash'])) {
            echo "✅✅✅ PASSWORD MATCHES! Login would work! ✅✅✅<br>";
            echo "<br>Try logging in at: <a href='login.php'>login.php</a>";
            echo "<br>Use: admin@hrms.com / Admin@123";
        } else {
            echo "❌ Password does NOT match!<br>";
            echo "Entered: " . $password . "<br>";
            echo "Hash in DB: " . $user['PasswordHash'] . "<br>";
            
            // Generate correct hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            echo "<br><strong>To fix, run this SQL in phpMyAdmin:</strong><br>";
            echo "<code>UPDATE Users SET PasswordHash = '" . $newHash . "' WHERE Email = 'admin@hrms.com';</code>";
        }
    } else {
        echo "❌ User not found!";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>