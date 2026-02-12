<?php
/**
 * Base Model Class
 * Parent class untuk semua model dengan fungsi CRUD generik
 */

class Model
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Get all records
     */
    public function all()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }

    /**
     * Find record by ID
     */
    public function find($id, $column = 'id')
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = :id LIMIT 1";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Insert new record
     */
    public function insert($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";

        if ($this->db->query($sql, $data)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update record
     */
    public function update($id, $data, $column = 'id')
    {
        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setParts);

        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$column} = :id";
        $data['id'] = $id;

        return $this->db->query($sql, $data) !== false;
    }

    /**
     * Delete record
     */
    public function delete($id, $column = 'id')
    {
        $sql = "DELETE FROM {$this->table} WHERE {$column} = :id";
        return $this->db->query($sql, ['id' => $id]) !== false;
    }

    /**
     * Count records
     */
    public function count($where = '')
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($where) {
            $sql .= " WHERE {$where}";
        }
        $result = $this->db->fetch($sql);
        return $result ? $result['total'] : 0;
    }

    /**
     * Execute custom query
     */
    public function query($sql, $params = [])
    {
        return $this->db->query($sql, $params);
    }

    /**
     * Fetch all with custom query
     */
    public function fetchAll($sql, $params = [])
    {
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Fetch single with custom query
     */
    public function fetch($sql, $params = [])
    {
        return $this->db->fetch($sql, $params);
    }
}
