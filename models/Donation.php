<?php
require_once __DIR__ . '/Database.php';

class Donation {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        try {
            $donationId = $this->db->insert('donations', $data);
            
            if ($donationId && $data['payment_status'] === 'completed') {
                // به‌روزرسانی مبلغ جمع‌آوری شده پروژه
                $this->updateProjectAmount($data['project_id'], $data['amount']);
            }
            
            return $donationId;
        } catch (PDOException $e) {
            // لاگ خطا
            error_log("خطا در ثبت کمک مالی: " . $e->getMessage());
            return false;
        }
    }

    private function updateProjectAmount($projectId, $amount) {
        $sql = "UPDATE charity_projects 
                SET current_amount = current_amount + ? 
                WHERE id = ?";
        return $this->db->query($sql, [$amount, $projectId]);
    }

    public function getById($id) {
        return $this->db->fetch(
            "SELECT d.*, p.title as project_title 
             FROM donations d 
             LEFT JOIN charity_projects p ON d.project_id = p.id 
             WHERE d.id = ?",
            [$id]
        );
    }

    public function updateStatus($id, $status, $transactionId = null) {
        $data = ['payment_status' => $status];
        if ($transactionId) {
            $data['transaction_id'] = $transactionId;
        }
        
        return $this->db->update('donations', $data, 'id = ?', [$id]);
    }

    public function getProjectDonations($projectId) {
        return $this->db->fetchAll(
            "SELECT * FROM donations WHERE project_id = ? ORDER BY donation_date DESC",
            [$projectId]
        );
    }

    public function getDonationStats($projectId = null) {
        $sql = "SELECT 
                COUNT(*) as total_donations,
                SUM(amount) as total_amount,
                AVG(amount) as avg_amount
                FROM donations 
                WHERE payment_status = 'completed'";
        $params = [];
        
        if ($projectId) {
            $sql .= " AND project_id = ?";
            $params[] = $projectId;
        }
        
        return $this->db->fetch($sql, $params);
    }

    public function getRecentDonations($limit = 10) {
        return $this->db->fetchAll(
            "SELECT d.*, p.title as project_title 
             FROM donations d 
             LEFT JOIN charity_projects p ON d.project_id = p.id 
             WHERE d.payment_status = 'completed' 
             ORDER BY d.donation_date DESC 
             LIMIT ?",
            [$limit]
        );
    }
} 