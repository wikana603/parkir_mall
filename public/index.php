<?php
/**
 * Front Controller / Entry Point
 * Semua request akan diproses melalui file ini
 */

// Start session
session_start();

// Load configurations
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

// Load helpers
require_once __DIR__ . '/../app/helpers/functions.php';

// Load core classes
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';

// DEBUG: Log URL
error_log("=== ROUTER DEBUG ===");
error_log("REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'not set'));
error_log("\$_GET['url']: " . ($_GET['url'] ?? 'not set'));

// Initialize router
$router = new Router();
