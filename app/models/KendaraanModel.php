<?php
/**
 * Kendaraan Model
 * Model untuk mengelola data kendaraan
 */

class KendaraanModel extends Model
{
    protected $table = 'tb_kendaraan';

    /**
     * Get all kendaraan with pagination
     */
    public function getAllKendaraan($limit = null, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";

        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
            return $this->db->fetchAll($sql, ['limit' => $limit, 'offset' => $offset]);
        }

        return $this->db->fetchAll($sql);
    }

    /**
     * Get kendaraan by ID
     */
    public function getKendaraanById($id)
    {
        return $this->find($id, 'id_kendaraan');
    }

    /**
     * Get kendaraan by plat nomor
     */
    public function getKendaraanByPlat($platNomor)
    {
        $sql = "SELECT * FROM {$this->table} WHERE plat_nomor = :plat_nomor LIMIT 1";
        return $this->db->fetch($sql, ['plat_nomor' => $platNomor]);
    }

    /**
     * Create kendaraan
     */
    public function createKendaraan($data)
    {
        return $this->insert($data);
    }

    /**
     * Update kendaraan
     */
    public function updateKendaraan($id, $data)
    {
        return $this->update($id, $data, 'id_kendaraan');
    }

    /**
     * Delete kendaraan
     */
    public function deleteKendaraan($id)
    {
        return $this->delete($id, 'id_kendaraan');
    }

    /**
     * Check if plat nomor exists
     */
    public function platExists($platNomor, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE plat_nomor = :plat_nomor";
        $params = ['plat_nomor' => $platNomor];

        if ($excludeId) {
            $sql .= " AND id_kendaraan != :id";
            $params['id'] = $excludeId;
        }

        $result = $this->db->fetch($sql, $params);
        return $result['total'] > 0;
    }

    /**
     * Search kendaraan
     */
    public function searchKendaraan($keyword)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE plat_nomor LIKE :keyword 
                OR pemilik LIKE :keyword 
                OR warna LIKE :keyword
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, ['keyword' => "%{$keyword}%"]);
    }
}
