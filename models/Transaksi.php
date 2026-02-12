<?php
class Transaksi {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readActive() {
        // Query sesuai tabel mall_transaksi dan mall_kendaraan
        $query = "SELECT t.*, k.plat_nomor, a.nama_area 
                  FROM mall_transaksi t
                  JOIN mall_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                  JOIN mall_area_parkir a ON t.id_area = a.id_area
                  WHERE t.status = 'masuk'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function prosesKeluar($id_parkir) {
        // Ambil data masuk dan tarif
        $query = "SELECT t.waktu_masuk, f.tarif_per_jam 
                  FROM mall_transaksi t
                  JOIN mall_tarif f ON t.id_tarif = f.id_tarif
                  WHERE t.id_parkir = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_parkir);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $masuk = new DateTime($data['waktu_masuk']);
            $keluar = new DateTime(); // Waktu sekarang
            $diff = $masuk->diff($keluar);
            $jam = $diff->h + ($diff->days * 24);
            if ($jam < 1) $jam = 1; // Minimal 1 jam

            $total = $jam * $data['tarif_per_jam'];

            $sql = "UPDATE mall_transaksi SET 
                    waktu_keluar = NOW(), 
                    durasi_jam = :jam, 
                    biaya_total = :total, 
                    status = 'keluar' 
                    WHERE id_parkir = :id";
            
            $upd = $this->conn->prepare($sql);
            $upd->bindParam(':jam', $jam);
            $upd->bindParam(':total', $total);
            $upd->bindParam(':id', $id_parkir);
            return $upd->execute();
        }
        return false;
    }
}