<?php
/**
 * Transaksi Model
 * Model untuk mengelola transaksi parkir
 */

class TransaksiModel extends Model
{
    protected $table = 'tb_transaksi';

    /**
     * Get all transaksi with details
     */
    public function getAllTransaksi($limit = null)
    {
        $sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.warna, k.pemilik,
                a.nama_area, u.nama_lengkap as petugas
                FROM {$this->table} t
                LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
                LEFT JOIN tb_user u ON t.id_user = u.id_user
                ORDER BY t.waktu_masuk DESC";

        if ($limit) {
            $sql .= " LIMIT :limit";
            return $this->db->fetchAll($sql, ['limit' => $limit]);
        }

        return $this->db->fetchAll($sql);
    }

    /**
     * Get transaksi by ID with details
     */
    public function getTransaksiById($id)
    {
        $sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.warna, k.pemilik,
                a.nama_area, u.nama_lengkap as petugas
                FROM {$this->table} t
                LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
                LEFT JOIN tb_user u ON t.id_user = u.id_user
                WHERE t.id_transaksi = :id LIMIT 1";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Get active transactions (status = masuk)
     */
    public function getActiveTransactions()
    {
        $sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, a.nama_area
                FROM {$this->table} t
                LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
                WHERE t.status = 'masuk'
                ORDER BY t.waktu_masuk DESC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Count active transactions
     */
    public function countActiveTransactions()
    {
        return $this->count("status = 'masuk'");
    }

    /**
     * Generate unique ticket number
     * Format: PKM-YYYYMMDD-XXXXX
     */
    public function generateNoTiket()
    {
        $dateStr = date('Ymd');
        $prefix = 'PKM-' . $dateStr . '-';

        // Get the last ticket number for today
        $sql = "SELECT no_tiket FROM {$this->table} 
                WHERE no_tiket LIKE :prefix 
                ORDER BY no_tiket DESC LIMIT 1";
        $result = $this->db->fetch($sql, ['prefix' => $prefix . '%']);

        if ($result) {
            // Extract sequence number and increment
            $lastSeq = (int)substr($result['no_tiket'], -5);
            $newSeq = $lastSeq + 1;
        }
        else {
            $newSeq = 1;
        }

        return $prefix . str_pad($newSeq, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Create check-in transaction
     */
    public function checkIn($data)
    {
        $data['no_tiket'] = $this->generateNoTiket();
        $data['waktu_masuk'] = date('Y-m-d H:i:s');
        $data['status'] = 'masuk';
        return $this->insert($data);
    }

    /**
     * Process check-out
     */
    public function checkOut($idTransaksi, $biayaTotal, $durasiJam)
    {
        $data = [
            'waktu_keluar' => date('Y-m-d H:i:s'),
            'durasi_jam' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'status' => 'keluar'
        ];

        return $this->update($idTransaksi, $data, 'id_transaksi');
    }

    /**
     * Check if kendaraan already parked
     */
    public function isKendaraanParked($idKendaraan)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE id_kendaraan = :id AND status = 'masuk'";
        $result = $this->db->fetch($sql, ['id' => $idKendaraan]);
        return $result['total'] > 0;
    }

    /**
     * Get active transaction by kendaraan
     */
    public function getActiveByKendaraan($idKendaraan)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE id_kendaraan = :id AND status = 'masuk' 
                LIMIT 1";
        return $this->db->fetch($sql, ['id' => $idKendaraan]);
    }

    /**
     * Get recent transactions
     */
    public function getRecentTransactions($limit = 10)
    {
        return $this->getAllTransaksi($limit);
    }

    /**
     * Count transactions by date
     */
    public function countByDate($date)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} 
                WHERE DATE(waktu_masuk) = :date";
        $result = $this->db->fetch($sql, ['date' => $date]);
        return $result['total'];
    }

    /**
     * Get revenue by date
     */
    public function getRevenueByDate($date)
    {
        $sql = "SELECT COALESCE(SUM(biaya_total), 0) as revenue 
                FROM {$this->table} 
                WHERE DATE(waktu_keluar) = :date AND status = 'keluar'";
        $result = $this->db->fetch($sql, ['date' => $date]);
        return $result['revenue'];
    }

    /**
     * Get revenue by month
     */
    public function getRevenueByMonth($year, $month)
    {
        $sql = "SELECT COALESCE(SUM(biaya_total), 0) as revenue 
                FROM {$this->table} 
                WHERE YEAR(waktu_keluar) = :year 
                AND MONTH(waktu_keluar) = :month 
                AND status = 'keluar'";
        $result = $this->db->fetch($sql, ['year' => $year, 'month' => $month]);
        return $result['revenue'];
    }

    /**
     * Get revenue by year
     */
    public function getRevenueByYear($year)
    {
        $sql = "SELECT COALESCE(SUM(biaya_total), 0) as revenue 
                FROM {$this->table} 
                WHERE YEAR(waktu_keluar) = :year AND status = 'keluar'";
        $result = $this->db->fetch($sql, ['year' => $year]);
        return $result['revenue'];
    }

    /**
     * Get daily revenue (for chart)
     */
    public function getDailyRevenue($days = 7)
    {
        $sql = "SELECT DATE(waktu_keluar) as tanggal, 
                COALESCE(SUM(biaya_total), 0) as revenue
                FROM {$this->table}
                WHERE waktu_keluar >= DATE_SUB(CURDATE(), INTERVAL :days DAY)
                AND status = 'keluar'
                GROUP BY DATE(waktu_keluar)
                ORDER BY tanggal ASC";
        return $this->db->fetchAll($sql, ['days' => $days]);
    }

    /**
     * Get monthly revenue (for chart)
     */
    public function getMonthlyRevenue($months = 12)
    {
        $sql = "SELECT DATE_FORMAT(waktu_keluar, '%Y-%m') as bulan,
                COALESCE(SUM(biaya_total), 0) as revenue
                FROM {$this->table}
                WHERE waktu_keluar >= DATE_SUB(CURDATE(), INTERVAL :months MONTH)
                AND status = 'keluar'
                GROUP BY DATE_FORMAT(waktu_keluar, '%Y-%m')
                ORDER BY bulan ASC";
        return $this->db->fetchAll($sql, ['months' => $months]);
    }

    /**
     * Get transactions by date range
     */
    public function getByDateRange($startDate, $endDate)
    {
        $sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik,
                a.nama_area, u.nama_lengkap as petugas
                FROM {$this->table} t
                LEFT JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                LEFT JOIN tb_area_parkir a ON t.id_area = a.id_area
                LEFT JOIN tb_user u ON t.id_user = u.id_user
                WHERE DATE(t.waktu_masuk) BETWEEN :start_date AND :end_date
                ORDER BY t.waktu_masuk DESC";
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
}
