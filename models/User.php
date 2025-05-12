<?php
require_once __DIR__ . '/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function login($username, $password) {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE username = ?",
            [$username]
        );

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']); // حذف رمز عبور از آرایه برای امنیت
            return $user;
        }
        return false;
    }

    public function register($data) {
        // هش کردن رمز عبور
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
        try {
            return $this->db->insert('users', $data);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // خطای تکراری بودن نام کاربری یا ایمیل
                return false;
            }
            throw $e;
        }
    }

    public function getById($id) {
        return $this->db->fetch(
            "SELECT id, username, full_name, email, phone, role, created_at FROM users WHERE id = ?",
            [$id]
        );
    }

    public function update($id, $data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return $this->db->update(
            'users',
            $data,
            'id = ?',
            [$id]
        );
    }

    public function delete($id) {
        return $this->db->delete('users', 'id = ?', [$id]);
    }

    public function getAllUsers($role = null) {
        $sql = "SELECT id, username, full_name, email, phone, role, created_at FROM users";
        $params = [];
        
        if ($role) {
            $sql .= " WHERE role = ?";
            $params[] = $role;
        }
        
        return $this->db->fetchAll($sql, $params);
    }
} 