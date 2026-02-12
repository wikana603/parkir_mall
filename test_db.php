<?php
// Test koneksi database
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/core/Database.php';

try {
    $db = Database::getInstance()->getConnection();
    echo "✅ Database connected successfully!<br><br>";

    // Test query user
    $stmt = $db->prepare("SELECT * FROM tb_user WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "✅ User 'admin' found!<br>";
        echo "Password hash in DB: " . $user['password'] . "<br><br>";

        // Test password
        $testPassword = 'admin123';
        if (password_verify($testPassword, $user['password'])) {
            echo "✅ Password verification SUCCESS!<br>";
        }
        else {
            echo "❌ Password verification FAILED!<br>";
            echo "Testing password: " . $testPassword . "<br>";
        }
    }
    else {
        echo "❌ User 'admin' NOT found in database!<br>";
    }


}
catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
