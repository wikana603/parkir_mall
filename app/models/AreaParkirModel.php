<?php
/**
 * Area Parkir Model
 * Model untuk mengelola area parkir
 */

class AreaParkirModel extends Model
{
    protected $table = 'tb_area_parkir';

    /**
     * Get all area parkir
     */
    public function getAllArea()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY nama_area ASC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Alias for getAllArea() - for consistency
     */
    public function all()
    {
        return $this->getAllArea();
    }

    /**
     * Get area by ID
     */
    public function getAreaById($id)
    {
        return $this->find($id, 'id_area');
    }

    /**
     * Get available areas by jenis kendaraan
     */
    public function getAvailableAreas($jenisKendaraan)
    {
        $sql = "SELECT * FROM {$this->table} 
                WHERE jenis_kendaraan = :jenis AND terisi < kapasitas
                ORDER BY nama_area ASC";
        return $this->db->fetchAll($sql, ['jenis' => $jenisKendaraan]);
    }

    /**
     * Create area parkir
     */
    public function createArea($data)
    {
        return $this->insert($data);
    }

    /**
     * Update area parkir
     */
    public function updateArea($id, $data)
    {
        return $this->update($id, $data, 'id_area');
    }

    /**
     * Delete area parkir
     */
    public function deleteArea($id)
    {
        return $this->delete($id, 'id_area');
    }

    /**
     * Increment terisi
     */
    public function incrementTerisi($idArea)
    {
        $sql = "UPDATE {$this->table} SET terisi = terisi + 1 WHERE id_area = :id";
        return $this->db->query($sql, ['id' => $idArea]);
    }

    /**
     * Decrement terisi
     */
    public function decrementTerisi($idArea)
    {
        $sql = "UPDATE {$this->table} SET terisi = terisi - 1 WHERE id_area = :id AND terisi > 0";
        return $this->db->query($sql, ['id' => $idArea]);
    }

    /**
     * Check if area is full
     */
    public function isFull($idArea)
    {
        $area = $this->getAreaById($idArea);
        return $area && $area['terisi'] >= $area['kapasitas'];
    }
}
