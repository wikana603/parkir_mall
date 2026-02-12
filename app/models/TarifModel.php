<?php
/**
 * Tarif Model
 * Model untuk mengelola tarif parkir
 */

class TarifModel extends Model
{
    protected $table = 'tb_tarif';

    /**
     * Get all tarif
     */
    public function getAllTarif()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY jenis_kendaraan ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Get tarif by ID
     */
    public function getTarifById($id)
    {
        return $this->find($id, 'id_tarif');
    }

    /**
     * Get tarif by jenis kendaraan
     */
    public function getTarifByJenis($jenisKendaraan)
    {
        $sql = "SELECT * FROM {$this->table} WHERE jenis_kendaraan = :jenis LIMIT 1";
        return $this->db->fetch($sql, ['jenis' => $jenisKendaraan]);
    }

    /**
     * Create tarif
     */
    public function createTarif($data)
    {
        return $this->insert($data);
    }

    /**
     * Update tarif
     */
    public function updateTarif($id, $data)
    {
        return $this->update($id, $data, 'id_tarif');
    }

    /**
     * Delete tarif
     */
    public function deleteTarif($id)
    {
        return $this->delete($id, 'id_tarif');
    }
}
