<?php
/**
 * User Model
 * Model untuk mengelola data user dan autentikasi
 */

class UserModel extends Model
{
    protected $table = 'tb_user';

    /**
     * Validate login credentials
     */
    public function validateLogin($username, $password)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        $user = $this->db->fetch($sql, ['username' => $username]);

        if ($user && $password === $user['password']) {
            return $user;
        }

        return false;
    }

    /**
     * Create new user
     */
    public function createUser($data)
    {
        // Password disimpan tanpa hash

        return $this->insert($data);
    }

    /**
     * Update user
     */
    public function updateUser($id, $data)
    {
        // Password disimpan tanpa hash
        if (isset($data['password']) && !empty($data['password'])) {
        // Password langsung disimpan apa adanya
        }
        else {
            unset($data['password']);
        }

        return $this->update($id, $data, 'id_user');
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        return $this->delete($id, 'id_user');
    }

    /**
     * Get user by ID
     */
    public function getUserById($id)
    {
        return $this->find($id, 'id_user');
    }

    /**
     * Get user by username
     */
    public function getUserByUsername($username)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username LIMIT 1";
        return $this->db->fetch($sql, ['username' => $username]);
    }

    /**
     * Get users by role
     */
    public function getUsersByRole($role)
    {
        $sql = "SELECT * FROM {$this->table} WHERE role = :role ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, ['role' => $role]);
    }

    /**
     * Check if username exists
     */
    public function usernameExists($username, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE username = :username";
        $params = ['username' => $username];

        if ($excludeId) {
            $sql .= " AND id_user != :id";
            $params['id'] = $excludeId;
        }

        $result = $this->db->fetch($sql, $params);
        return $result['total'] > 0;
    }

    /**
     * Get all users
     */
    public function getAllUsers()
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
}
