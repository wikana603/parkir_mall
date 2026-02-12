<?php
/**
 * Helper Functions
 * Fungsi-fungsi helper untuk digunakan di seluruh aplikasi
 */

/**
 * Redirect helper
 */
function redirect($url)
{
    header('Location: ' . BASE_URL . '/' . $url);
    exit;
}

/**
 * Old input value (for form repopulation)
 */
function old($key, $default = '')
{
    return isset($_POST[$key]) ? htmlspecialchars($_POST[$key]) : $default;
}

/**
 * Sanitize input
 */
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Format currency (Rupiah)
 */
function formatRupiah($number)
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Format date
 */
function formatDate($date, $format = 'd-m-Y H:i')
{
    return date($format, strtotime($date));
}

/**
 * Calculate duration in hours
 */
function calculateDuration($start, $end)
{
    $start_time = strtotime($start);
    $end_time = strtotime($end);
    $diff = $end_time - $start_time;
    return round($diff / 3600, 2); // Convert to hours
}

/**
 * Calculate parking fee
 */
function calculateParkingFee($duration, $tarifPerJam)
{
    // Minimum 1 hour
    $hours = ceil($duration);
    return $hours * $tarifPerJam;
}

/**
 * Check if request is POST
 */
function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request is GET
 */
function isGet()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Generate random string
 */
function generateRandomString($length = 10)
{
    return bin2hex(random_bytes($length / 2));
}

/**
 * Validate email
 */
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get current user
 */
function currentUser()
{
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'nama' => $_SESSION['nama'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['role'] ?? null
    ];
}

/**
 * Check if user is logged in
 */
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

/**
 * Dump and die (for debugging)
 */
function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die();
}

/**
 * Asset URL helper
 */
function asset($path)
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * URL helper
 */
function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}
