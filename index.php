<?php
// PAKSA ERROR MUNCUL
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cek apakah file benar-benar ada sebelum dipanggil
$files = [
    'config/Database.php',
    'models/Transaksi.php',
    'controllers/parkirController.php'
];

foreach ($files as $file) {
    if (!file_exists($file)) {
        die("ERROR: File <b>$file</b> tidak ditemukan! Periksa penulisan nama file kamu.");
    }
    require_once $file;
}

// Jalankan aplikasi
try {
    $app = new ParkirController();
    $action = isset($_GET['action']) ? $_GET['action'] : 'index';

    if ($action == 'checkout') {
        $app->checkout();
    } else {
        $app->index();
    }
} catch (Exception $e) {
    echo "Terjadi kesalahan sistem: " . $e->getMessage();
}