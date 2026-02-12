<?php
session_start();
session_destroy();
echo "✅ Session cleared!<br><br>";
echo "<a href='public/'>Go to login page</a>";
?>
