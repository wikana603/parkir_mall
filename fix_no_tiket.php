<?php
/**
 * Script to add no_tiket column and update existing records
 */
try {
    $pdo = new PDO('mysql:host=localhost;dbname=parkir_mall', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if column exists
    $cols = $pdo->query('SHOW COLUMNS FROM tb_transaksi')->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('no_tiket', $cols)) {
        // Add column
        $pdo->exec('ALTER TABLE tb_transaksi ADD COLUMN no_tiket VARCHAR(20) NULL AFTER id_transaksi');
        echo "Column 'no_tiket' added successfully.\n";
    }
    else {
        echo "Column 'no_tiket' already exists.\n";
    }

    // Update existing records that don't have no_tiket
    $rows = $pdo->query('SELECT id_transaksi, waktu_masuk FROM tb_transaksi WHERE no_tiket IS NULL OR no_tiket = "" ORDER BY id_transaksi')->fetchAll(PDO::FETCH_ASSOC);

    if (count($rows) > 0) {
        $stmt = $pdo->prepare('UPDATE tb_transaksi SET no_tiket = :no_tiket WHERE id_transaksi = :id');

        foreach ($rows as $i => $row) {
            $dateStr = date('Ymd', strtotime($row['waktu_masuk']));
            $seq = str_pad($row['id_transaksi'], 5, '0', STR_PAD_LEFT);
            $noTiket = 'PKM-' . $dateStr . '-' . $seq;

            $stmt->execute([
                'no_tiket' => $noTiket,
                'id' => $row['id_transaksi']
            ]);
            echo "Updated id_transaksi={$row['id_transaksi']} -> no_tiket={$noTiket}\n";
        }
        echo "\nUpdated " . count($rows) . " records.\n";
    }
    else {
        echo "All records already have no_tiket.\n";
    }

    echo "\nDone!\n";

}
catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
