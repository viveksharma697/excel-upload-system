<?php
/**
 * Base Migration Class
 * All migrations should extend this class
 */

abstract class Migration {
    protected $pdo;
    protected $migrationName;
    
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->migrationName = get_class($this);
    }
    
    /**
     * Run the migration
     */
    abstract public function up();
    
    /**
     * Reverse the migration
     */
    abstract public function down();
    
    /**
     * Get migration name
     */
    public function getName() {
        return $this->migrationName;
    }
    
    /**
     * Execute SQL statement
     */
    protected function execute($sql) {
        try {
            $this->pdo->exec($sql);
            return true;
        } catch (PDOException $e) {
            throw new Exception("Migration error: " . $e->getMessage());
        }
    }
    
    /**
     * Check if table exists
     */
    protected function tableExists($tableName) {
        $stmt = $this->pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$tableName]);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Check if column exists in table
     */
    protected function columnExists($tableName, $columnName) {
        $stmt = $this->pdo->prepare("SHOW COLUMNS FROM `$tableName` LIKE ?");
        $stmt->execute([$columnName]);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Check if index exists
     */
    protected function indexExists($tableName, $indexName) {
        $stmt = $this->pdo->prepare("SHOW INDEX FROM `$tableName` WHERE Key_name = ?");
        $stmt->execute([$indexName]);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Drop table if exists
     */
    protected function dropTableIfExists($tableName) {
        $this->execute("DROP TABLE IF EXISTS `$tableName`");
    }
    
    /**
     * Create table SQL helper
     */
    protected function createTable($tableName, $columns, $options = []) {
        $sql = "CREATE TABLE `$tableName` (\n";
        $sql .= "  " . implode(",\n  ", $columns) . "\n";
        $sql .= ")";
        
        // Add table options
        if (!empty($options)) {
            $sql .= " " . implode(" ", $options);
        } else {
            $sql .= " ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        }
        
        $this->execute($sql);
    }
    
    /**
     * Add column to table
     */
    protected function addColumn($tableName, $columnName, $columnDefinition) {
        if (!$this->columnExists($tableName, $columnName)) {
            $sql = "ALTER TABLE `$tableName` ADD COLUMN `$columnName` $columnDefinition";
            $this->execute($sql);
        }
    }
    
    /**
     * Drop column from table
     */
    protected function dropColumn($tableName, $columnName) {
        if ($this->columnExists($tableName, $columnName)) {
            $sql = "ALTER TABLE `$tableName` DROP COLUMN `$columnName`";
            $this->execute($sql);
        }
    }
    
    /**
     * Add index to table
     */
    protected function addIndex($tableName, $indexName, $columns, $type = 'INDEX') {
        if (!$this->indexExists($tableName, $indexName)) {
            $columnList = is_array($columns) ? implode('`, `', $columns) : $columns;
            $sql = "ALTER TABLE `$tableName` ADD $type `$indexName` (`$columnList`)";
            $this->execute($sql);
        }
    }
    
    /**
     * Drop index from table
     */
    protected function dropIndex($tableName, $indexName) {
        if ($this->indexExists($tableName, $indexName)) {
            $sql = "ALTER TABLE `$tableName` DROP INDEX `$indexName`";
            $this->execute($sql);
        }
    }
    
    /**
     * Log migration execution
     */
    protected function log($message) {
        echo "[" . date('Y-m-d H:i:s') . "] " . $this->migrationName . ": " . $message . "\n";
    }
}
?>