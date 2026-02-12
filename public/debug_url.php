<?php
// Debug URL parsing
echo "<h2>URL Debug Info</h2>";
echo "<pre>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'not set') . "\n";
echo "\$_GET: ";
print_r($_GET);
echo "\n";

// Simulate parseUrl
if (isset($_GET['url'])) {
    $url = explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
    echo "URL exploded (before filter): ";
    print_r($url);

    $url = array_filter($url, function ($value) {
        return $value !== '';
    });
    echo "\nURL after filter: ";
    print_r($url);

    $url = array_values($url);
    echo "\nURL after re-index: ";
    print_r($url);

    echo "\n\nController would be: " . ((!empty($url) && isset($url[0])) ? ucfirst($url[0]) . 'Controller' : 'AuthController') . "\n";
    echo "Method would be: " . (isset($url[1]) ? $url[1] : 'login') . "\n";
}
else {
    echo "\$_GET['url'] not set - will use default AuthController::login\n";
}
echo "</pre>";
?>
