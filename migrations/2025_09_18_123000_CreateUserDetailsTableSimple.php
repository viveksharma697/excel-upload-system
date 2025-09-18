<?php
/**
 * Migration: CreateUserDetailsTableSimple
 * Created: 2025-09-18 12:30:00
 */

class CreateUserDetailsTableSimple extends Migration {
    
    /**
     * Run the migration
     */
    public function up() {
        $this->log('Creating user_details table...');
        
        // Check if table already exists
        if ($this->tableExists('user_details')) {
            $this->log('Table user_details already exists, skipping creation');
            return;
        }
        
        $sql = "CREATE TABLE user_details (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            department VARCHAR(255) NOT NULL,
            dateOfBirth DATE NOT NULL,
            bloodGroup VARCHAR(5) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            
            INDEX idx_user_details_name (name),
            INDEX idx_user_details_department (department),
            INDEX idx_user_details_blood_group (bloodGroup),
            INDEX idx_user_details_created_at (created_at),
            UNIQUE KEY idx_user_details_unique (name, department, dateOfBirth, bloodGroup)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $this->execute($sql);
        $this->log('user_details table created successfully with indexes');
    }
    
    /**
     * Reverse the migration
     */
    public function down() {
        $this->log('Dropping user_details table...');
        $this->dropTableIfExists('user_details');
        $this->log('user_details table dropped successfully');
    }
}