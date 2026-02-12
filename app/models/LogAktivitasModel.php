<?php
/**
 * Log Aktivitas Model
 * Model untuk logging aktivitas user
 */

class LogAktivitasModel extends Model
{
    protected $table = 'tb_log_aktivitas';

    /**
     * Log aktivitas
     */
    public function log($idUser, $aktivitas)
    {
        return $this->insert([
            'id_user' => $idUser,
            'aktivitas' => $aktivitas,
            'waktu_aktivitas' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get all logs with user info
     */
    public function getAllLogs($limit = 100)
    {
        $sql = "SELECT l.*, u.nama_lengkap, u.username, u.role 
                FROM {$this->table} l
                LEFT JOIN tb_user u ON l.id_user = u.id_user
                ORDER BY l.waktu_aktivitas DESC
                LIMIT :limit";
        return $this->db->fetchAll($sql, ['limit' => $limit]);
    }

    /**
     * Get logs by user
     */
    public function getLogsByUser($idUser)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE id_user = :id_user 
                ORDER BY waktu_aktivitas DESC";
        return $this->db->fetchAll($sql, ['id_user' => $idUser]);
    }

    /**
     * Get logs by date range
     */
    public function getLogsByDateRange($startDate, $endDate)
    {
        $sql = "SELECT l.*, u.nama_lengkap, u.username, u.role 
                FROM {$this->table} l
                LEFT JOIN tb_user u ON l.id_user = u.id_user
                WHERE DATE(l.waktu_aktivitas) BETWEEN :start_date AND :end_date
                ORDER BY l.waktu_aktivitas DESC";
        return $this->db->fetchAll($sql, [
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }
}
