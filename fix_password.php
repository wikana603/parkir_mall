<?php
// Update password untuk semua user
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/core/Database.php';

try {
    $db = Database::getInstance()->getConnection();

    // Generate correct password hash for 'admin123'
    $correctHash = password_hash('admin123', PASSWORD_DEFAULT);

    echo "New password hash for 'admin123': " . $correctHash . "<br><br>";

    // Update all users with correct password
    $sql = "UPDATE tb_user SET password = :password";
    $stmt = $db->prepare($sql);
    $stmt->execute(['password' => $correctHash]);

    echo "✅ Password updated for ALL users!<br><br>";

    // Test verification
    $stmt = $db->prepare("SELECT * FROM tb_user WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (password_verify('admin123', $user['password'])) {
        echo "✅ Password verification SUCCESS!<br>";
        echo "<br><strong>Now you can login with:</strong><br>";
        echo "Username: admin<br>";
        echo "Password: admin123<br>";
    }
    else {
        echo "❌ Still failed!";
    }


}
catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
