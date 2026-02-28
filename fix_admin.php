<?php
// fix_admin.php
// Run this file once to reset your admin password

 $host = 'localhost';
 $db   = 'red_lotus_db';
 $user = 'root';
 $pass = '';

try {
    // Connect to Database
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Generate a NEW secure hash for the password 'admin123'
    $newPasswordPlain = 'admin123';
    $newHash = password_hash($newPasswordPlain, PASSWORD_DEFAULT);

    // 2. Update the database
    // First, make sure the user exists
    $check = $pdo->query("SELECT * FROM admins WHERE username = 'admin'");
    
    if ($check->rowCount() > 0) {
        // Update existing user
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = 'admin'");
        $stmt->execute([$newHash]);
        echo "SUCCESS: Password updated for existing user 'admin'.<br>";
    } else {
        // Create new user if it doesn't exist
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES ('admin', ?)");
        $stmt->execute([$newHash]);
        echo "SUCCESS: New user 'admin' created.<br>";
    }

    echo "<strong>You can now login with:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br>";
    echo "<br><em>Please delete this file (fix_admin.php) after you are done for security.</em>";

} catch (PDOException $e) {
    echo "ERROR: " . $e->getMessage();
    echo "<br>Make sure your database name in this file matches your actual database name.";
}
?>