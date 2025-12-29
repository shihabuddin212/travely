<?php
/**
 * Daily Backup Script
 * Run via cron: 0 2 * * * php /path/to/daily-backup.php
 */

require_once __DIR__ . '/../bootstrap.php';

$backupDir = STORAGE_PATH . '/backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

$timestamp = date('Y-m-d_H-i-s');
$filename = "travely_backup_{$timestamp}.sql";
$filepath = "{$backupDir}/{$filename}";

// Database credentials
$host = $_ENV['DB_HOST'];
$user = $_ENV['DB_USER'];
$pass = $_ENV['DB_PASS'];
$dbname = $_ENV['DB_NAME'];

// Create backup using mysqldump
$command = "mysqldump -h {$host} -u {$user} -p{$pass} {$dbname} > {$filepath} 2>&1";
$output = [];
$returnVar = 0;

exec($command, $output, $returnVar);

if ($returnVar === 0 && file_exists($filepath)) {
    // Compress the backup
    $zipFile = "{$filepath}.gz";
    exec("gzip {$filepath}", $output, $returnVar);
    
    if ($returnVar === 0) {
        echo "Backup created successfully: {$zipFile}\n";
        
        // Delete old backups (keep last 30 days)
        $keepDays = intval($_ENV['BACKUP_KEEP_DAYS'] ?? 30);
        $cutoffTime = time() - ($keepDays * 24 * 60 * 60);
        
        $files = glob("{$backupDir}/*.sql.gz");
        foreach ($files as $file) {
            if (filemtime($file) < $cutoffTime) {
                unlink($file);
                echo "Deleted old backup: " . basename($file) . "\n";
            }
        }
    } else {
        error_log("Failed to compress backup: {$filepath}");
    }
} else {
    error_log("Backup failed: " . implode("\n", $output));
}

echo "Backup script completed at " . date('Y-m-d H:i:s') . "\n";
