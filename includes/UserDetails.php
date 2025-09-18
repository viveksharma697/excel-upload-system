<?php
require_once 'Database.php';

/**
 * UserDetails Model Class
 * Handles all database operations for user_details table
 */
class UserDetails {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Check if user already exists in database
     */
    public function userExists($name, $department, $dateOfBirth, $bloodGroup) {
        $sql = "SELECT id FROM user_details WHERE name = ? AND department = ? AND dateOfBirth = ? AND bloodGroup = ?";
        $result = $this->db->fetch($sql, [$name, $department, $dateOfBirth, $bloodGroup]);
        return $result !== false;
    }
    
    /**
     * Insert new user details
     */
    public function insertUser($name, $department, $dateOfBirth, $bloodGroup) {
        try {
            // Check if user already exists
            if ($this->userExists($name, $department, $dateOfBirth, $bloodGroup)) {
                return false; // User already exists
            }
            
            $sql = "INSERT INTO user_details (name, department, dateOfBirth, bloodGroup) VALUES (?, ?, ?, ?)";
            $id = $this->db->insert($sql, [$name, $department, $dateOfBirth, $bloodGroup]);
            return $id;
        } catch (Exception $e) {
            throw new Exception("Failed to insert user: " . $e->getMessage());
        }
    }
    
    /**
     * Bulk insert users with duplicate checking
     */
    public function bulkInsertUsers($users) {
        $inserted = 0;
        $skipped = 0;
        $errors = [];
        
        $this->db->beginTransaction();
        
        try {
            foreach ($users as $user) {
                if ($this->userExists($user['name'], $user['department'], $user['dateOfBirth'], $user['bloodGroup'])) {
                    $skipped++;
                } else {
                    $this->insertUser($user['name'], $user['department'], $user['dateOfBirth'], $user['bloodGroup']);
                    $inserted++;
                }
            }
            
            $this->db->commit();
            
            return [
                'inserted' => $inserted,
                'skipped' => $skipped,
                'errors' => $errors
            ];
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("Bulk insert failed: " . $e->getMessage());
        }
    }
}
?>