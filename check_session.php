<?php
session_start();

echo "<h2>Session Debug</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['user_id'])) {
    echo "<br>✅ User is LOGGED IN!<br>";
    echo "User ID: " . $_SESSION['user_id'] . "<br>";
    echo "Username: " . $_SESSION['username'] . "<br>";
    echo "Role: " . $_SESSION['role'] . "<br>";
}
else {
    echo "<br>❌ User is NOT logged in<br>";
}

echo "<br><a href='public/'>Go to dashboard</a>";
?>
