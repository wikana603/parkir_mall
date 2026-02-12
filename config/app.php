<?php
/**
 * Application Configuration
 * Konfigurasi umum aplikasi
 */

// Base URL
define('BASE_URL', 'http://localhost/parkir_mall/public');

// Application Name
define('APP_NAME', 'Parkir Mall');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour

// Upload Configuration
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('MAX_FILE_SIZE', 2097152); // 2MB
