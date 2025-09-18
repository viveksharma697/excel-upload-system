<?php
require_once 'Migration.php';
require_once 'Database.php';

/**
 * Migration Manager Class
 * Handles running and tracking database migrations
 */
class MigrationManager {
    private $pdo;
    private $migrationsPath;
    private $migrationsTable = 'migrations';
    private $migrationsTableChecked = false;
    
    public function __construct() {
        $db = Database::getInstance();
        $this->pdo = $db->getConnection();
        $this->migrationsPath = __DIR__ . '/../migrations/';
    }
    
    /**
     * Ensure migrations tracking table exists (lazy loading)
     */
    private function ensureMigrationsTable() {
        if ($this->migrationsTableChecked) {
            return; // Already checked and created if needed
        }
        
        if (!$this->migrationsTableExists()) {
            $this->createMigrationsTable();
        }
        
        $this->migrationsTableChecked = true;
    }
    
    /**
     * Check if migrations table exists
     */
    private function migrationsTableExists() {
        try {
            $stmt = $this->pdo->prepare("SHOW TABLES LIKE ?");
            $stmt->execute([$this->migrationsTable]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Create migrations tracking table (only called when table doesn't exist)
     */
    private function createMigrationsTable() {
        $sql = "CREATE TABLE `{$this->migrationsTable}` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `migration` VARCHAR(255) NOT NULL,
            `batch` INT(11) NOT NULL,
            `executed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `migration_unique` (`migration`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $this->pdo->exec($sql);
            
            // Only log in CLI mode when table is actually created
            if (php_sapi_name() === 'cli') {
                echo "✓ Migrations tracking table created\n";
            }
        } catch (PDOException $e) {
            // Table already exists, ignore the error
            if ($e->getCode() !== '42S01') { // Table already exists error code
                throw $e;
            }
        }
    }
    
    /**
     * Get all migration files
     */
    private function getMigrationFiles() {
        $files = glob($this->migrationsPath . '*.php');
        sort($files);
        return $files;
    }
    
    /**
     * Get executed migrations
     */
    private function getExecutedMigrations() {
        $this->ensureMigrationsTable();
        $stmt = $this->pdo->query("SELECT migration FROM {$this->migrationsTable} ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Get pending migrations
     */
    public function getPendingMigrations() {
        $allMigrations = [];
        $files = $this->getMigrationFiles();
        
        foreach ($files as $file) {
            $allMigrations[] = basename($file, '.php');
        }
        
        $executed = $this->getExecutedMigrations();
        return array_diff($allMigrations, $executed);
    }
    
    /**
     * Run all pending migrations
     */
    public function migrate() {
        $pending = $this->getPendingMigrations();
        
        if (empty($pending)) {
            echo "No pending migrations found.\n";
            return;
        }
        
        $batch = $this->getNextBatch();
        
        echo "Running " . count($pending) . " migration(s):\n";
        echo str_repeat("-", 50) . "\n";
        
        foreach ($pending as $migrationName) {
            $this->runMigration($migrationName, $batch);
        }
        
        echo str_repeat("-", 50) . "\n";
        echo "Migration completed successfully!\n";
    }
    
    /**
     * Run a specific migration
     */
    private function runMigration($migrationName, $batch) {
        $file = $this->migrationsPath . $migrationName . '.php';
        
        if (!file_exists($file)) {
            throw new Exception("Migration file not found: $file");
        }
        
        require_once $file;
        
        // Extract class name from filename (assuming format: YYYY_MM_DD_HHMMSS_ClassName)
        $parts = explode('_', $migrationName);
        $className = end($parts);
        
        if (!class_exists($className)) {
            throw new Exception("Migration class '$className' not found in file: $file");
        }
        
        $migration = new $className($this->pdo);
        
        try {
            echo "Migrating: $migrationName ... ";
            $migration->up();
            
            // Record migration as executed
            $stmt = $this->pdo->prepare("INSERT INTO {$this->migrationsTable} (migration, batch) VALUES (?, ?)");
            $stmt->execute([$migrationName, $batch]);
            
            echo "DONE\n";
            
        } catch (Exception $e) {
            echo "FAILED\n";
            throw new Exception("Migration '$migrationName' failed: " . $e->getMessage());
        }
    }
    
    /**
     * Rollback last batch of migrations
     */
    public function rollback($steps = 1) {
        $batches = $this->getLastBatches($steps);
        
        if (empty($batches)) {
            echo "No migrations to rollback.\n";
            return;
        }
        
        echo "Rolling back " . count($batches) . " migration(s):\n";
        echo str_repeat("-", 50) . "\n";
        
        foreach (array_reverse($batches) as $migrationName) {
            $this->rollbackMigration($migrationName);
        }
        
        echo str_repeat("-", 50) . "\n";
        echo "Rollback completed successfully!\n";
    }
    
    /**
     * Rollback a specific migration
     */
    private function rollbackMigration($migrationName) {
        $file = $this->migrationsPath . $migrationName . '.php';
        
        require_once $file;
        
        $parts = explode('_', $migrationName);
        $className = end($parts);
        
        $migration = new $className($this->pdo);
        
        try {
            echo "Rolling back: $migrationName ... ";
            $migration->down();
            
            // Remove migration record
            $stmt = $this->pdo->prepare("DELETE FROM {$this->migrationsTable} WHERE migration = ?");
            $stmt->execute([$migrationName]);
            
            echo "DONE\n";
            
        } catch (Exception $e) {
            echo "FAILED\n";
            throw new Exception("Rollback '$migrationName' failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get last batches of migrations
     */
    private function getLastBatches($steps) {
        $this->ensureMigrationsTable();
        $stmt = $this->pdo->prepare("
            SELECT migration FROM {$this->migrationsTable} 
            WHERE batch IN (
                SELECT DISTINCT batch FROM {$this->migrationsTable} 
                ORDER BY batch DESC 
                LIMIT ?
            ) 
            ORDER BY id DESC
        ");
        $stmt->execute([$steps]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Get next batch number
     */
    private function getNextBatch() {
        $this->ensureMigrationsTable();
        $stmt = $this->pdo->query("SELECT MAX(batch) as max_batch FROM {$this->migrationsTable}");
        $result = $stmt->fetch();
        return ($result['max_batch'] ?? 0) + 1;
    }
    
    /**
     * Get migration status
     */
    public function status() {
        $pending = $this->getPendingMigrations();
        $executed = $this->getExecutedMigrations();
        
        echo "Migration Status:\n";
        echo str_repeat("=", 50) . "\n";
        echo "Executed: " . count($executed) . "\n";
        echo "Pending: " . count($pending) . "\n";
        echo "\n";
        
        if (!empty($executed)) {
            echo "Executed Migrations:\n";
            echo str_repeat("-", 30) . "\n";
            foreach ($executed as $migration) {
                echo "✓ $migration\n";
            }
            echo "\n";
        }
        
        if (!empty($pending)) {
            echo "Pending Migrations:\n";
            echo str_repeat("-", 30) . "\n";
            foreach ($pending as $migration) {
                echo "○ $migration\n";
            }
        }
    }
    
    /**
     * Create a new migration file
     */
    public function createMigration($name) {
        $timestamp = date('Y_m_d_His');
        $className = ucfirst(camelCase($name));
        $filename = "{$timestamp}_{$className}.php";
        $filepath = $this->migrationsPath . $filename;
        
        $template = $this->getMigrationTemplate($className);
        
        if (file_put_contents($filepath, $template)) {
            echo "Migration created: $filename\n";
            return $filepath;
        } else {
            throw new Exception("Failed to create migration file: $filepath");
        }
    }
    
    /**
     * Get migration template
     */
    private function getMigrationTemplate($className) {
        return "<?php
/**
 * Migration: $className
 * Created: " . date('Y-m-d H:i:s') . "
 */

class $className extends Migration {
    
    /**
     * Run the migration
     */
    public function up() {
        // TODO: Implement migration logic
        \$this->log('Running migration...');
        
        // Example: Create table
        // \$this->createTable('example_table', [
        //     'id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY',
        //     'name VARCHAR(255) NOT NULL',
        //     'created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
        // ]);
    }
    
    /**
     * Reverse the migration
     */
    public function down() {
        // TODO: Implement rollback logic
        \$this->log('Rolling back migration...');
        
        // Example: Drop table
        // \$this->dropTableIfExists('example_table');
    }
}
";
    }
}

/**
 * Convert string to camelCase
 */
function camelCase($string) {
    return str_replace(' ', '', ucwords(str_replace('_', ' ', $string)));
}
?>