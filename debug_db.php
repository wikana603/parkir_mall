<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

try {
    $db = Database::getInstance();

    // Check if table exists
    $tables = $db->fetchAll("SHOW TABLES");
    echo "=== TABLES IN DATABASE ===\n";
    print_r($tables);

    // Check tb_kendaraan structure
    echo "\n=== TB_KENDARAAN STRUCTURE ===\n";
    $structure = $db->fetchAll("DESCRIBE tb_kendaraan");
    print_r($structure);

    // Check current data
    echo "\n=== CURRENT DATA ===\n";
    $data = $db->fetchAll("SELECT * FROM tb_kendaraan");
    echo "Total records: " . count($data) . "\n";
    print_r($data);


}
catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
