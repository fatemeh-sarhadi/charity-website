<?php
require_once __DIR__ . '/Database.php';

class Project {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        try {
            return $this->db->insert('charity_projects', $data);
        } catch (PDOException $e) {
            error_log("خطا در ایجاد پروژه: " . $e->getMessage());
            return false;
        }
    }

    public function getById($id) {
        return $this->db->fetch(
            "SELECT p.*, u.full_name as creator_name 
             FROM charity_projects p 
             LEFT JOIN users u ON p.created_by = u.id 
             WHERE p.id = ?",
            [$id]
        );
    }

    public function update($id, $data) {
        return $this->db->update(
            'charity_projects',
            $data,
            'id = ?',
            [$id]
        );
    }

    public function delete($id) {
        // بررسی وجود کمک‌های مالی برای این پروژه
        $donations = $this->db->fetch(
            "SELECT COUNT(*) as count FROM donations WHERE project_id = ?",
            [$id]
        );

        if ($donations['count'] > 0) {
            // اگر کمک مالی وجود دارد، فقط وضعیت را به لغو شده تغییر می‌دهیم
            return $this->update($id, ['status' => 'cancelled']);
        }

        return $this->db->delete('charity_projects', 'id = ?', [$id]);
    }

    public function getAllProjects($status = null) {
        $sql = "SELECT p.*, u.full_name as creator_name,
                (SELECT COUNT(*) FROM donations d WHERE d.project_id = p.id) as donation_count
                FROM charity_projects p 
                LEFT JOIN users u ON p.created_by = u.id";
        $params = [];

        if ($status) {
            $sql .= " WHERE p.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY p.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function getActiveProjects() {
        return $this->db->fetchAll(
            "SELECT p.*, 
             (p.current_amount / p.goal_amount * 100) as progress_percentage
             FROM charity_projects p 
             WHERE p.status = 'active' 
             AND (p.end_date IS NULL OR p.end_date >= CURDATE())
             ORDER BY p.created_at DESC"
        );
    }

    public function updateProgress($id) {
        $project = $this->getById($id);
        
        if ($project && $project['current_amount'] >= $project['goal_amount']) {
            return $this->update($id, ['status' => 'completed']);
        }
        
        return true;
    }

    public function getProjectStats() {
        return $this->db->fetch(
            "SELECT 
             COUNT(*) as total_projects,
             COUNT(CASE WHEN status = 'active' THEN 1 END) as active_projects,
             COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_projects,
             SUM(current_amount) as total_raised,
             SUM(goal_amount) as total_goal
             FROM charity_projects"
        );
    }
} 