<?php
/**
 * Queue Runner - Process background jobs
 * Run via cron every 5 minutes
 */

require_once __DIR__ . '/../bootstrap.php';

use App\Core\Database;

$db = Database::getInstance()->getConnection();

// Get pending jobs
$stmt = $db->prepare("
    SELECT * FROM queue_jobs 
    WHERE status = 'pending' 
    AND (run_at IS NULL OR run_at <= NOW())
    AND attempts < 3
    ORDER BY created_at ASC
    LIMIT 10
");
$stmt->execute();
$jobs = $stmt->fetchAll();

foreach ($jobs as $job) {
    try {
        // Update status to processing
        $updateStmt = $db->prepare("
            UPDATE queue_jobs 
            SET status = 'processing', attempts = attempts + 1 
            WHERE id = :id
        ");
        $updateStmt->execute(['id' => $job['id']]);
        
        $payload = json_decode($job['payload_json'], true);
        
        // Process based on job type
        switch ($job['type']) {
            case 'email':
                processEmail($payload);
                break;
            case 'sms':
                processSMS($payload);
                break;
            case 'pdf':
                processPDF($payload);
                break;
            case 'notification':
                processNotification($payload);
                break;
        }
        
        // Mark as completed
        $completeStmt = $db->prepare("
            UPDATE queue_jobs 
            SET status = 'completed', completed_at = NOW() 
            WHERE id = :id
        ");
        $completeStmt->execute(['id' => $job['id']]);
        
        echo "Processed job #{$job['id']} ({$job['type']})\n";
        
    } catch (Exception $e) {
        // Mark as failed if max attempts reached
        $status = $job['attempts'] >= 2 ? 'failed' : 'pending';
        $failStmt = $db->prepare("
            UPDATE queue_jobs 
            SET status = :status, run_at = DATE_ADD(NOW(), INTERVAL 5 MINUTE)
            WHERE id = :id
        ");
        $failStmt->execute(['status' => $status, 'id' => $job['id']]);
        
        error_log("Queue job #{$job['id']} failed: " . $e->getMessage());
    }
}

function processEmail($payload) {
    // TODO: Implement email sending using PHPMailer
    // Example:
    // $mail = new PHPMailer();
    // $mail->setFrom($_ENV['MAIL_FROM_ADDRESS']);
    // $mail->addAddress($payload['to']);
    // $mail->Subject = $payload['subject'];
    // $mail->Body = $payload['body'];
    // $mail->send();
}

function processSMS($payload) {
    // TODO: Implement SMS sending
    // Use SSL Wireless or other BD SMS gateways
}

function processPDF($payload) {
    // TODO: Generate PDF using TCPDF
}

function processNotification($payload) {
    // TODO: Send push notifications if implemented
}

echo "Queue runner completed at " . date('Y-m-d H:i:s') . "\n";
