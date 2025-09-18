<?php
/**
 * Migration Runner Script
 * Runs all pending migrations
 */

require_once 'includes/config.php';
require_once 'includes/MigrationManager.php';

try {
    echo "Starting migration process...\n";
    echo str_repeat("=", 50) . "\n";
    
    $migrationManager = new MigrationManager();
    $migrationManager->migrate();
    
    echo str_repeat("=", 50) . "\n";
    echo "All migrations completed successfully!\n";
    
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
?>