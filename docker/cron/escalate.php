<?php
/**
 * Ticket Auto-Escalation Cron Job
 *
 * Runs hourly. Flags tickets as 'escalated' if they've been 'open'
 * for more than 7 days without resolution.
 */

declare(strict_types=1);

// Load config
$config = require '/var/www/html/config.php';

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['db']['host'],
        $config['db']['port'],
        $config['db']['database']
    );

    $pdo = new PDO($dsn, $config['db']['username'], $config['db']['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Find tickets that need escalation
    $stmt = $pdo->prepare("
        UPDATE tickets
        SET status = 'escalated', escalated_at = NOW(), updated_at = NOW()
        WHERE status = 'open'
        AND created_at < NOW() - INTERVAL 7 DAY
        AND escalated_at IS NULL
    ");

    $stmt->execute();
    $count = $stmt->rowCount();

    $timestamp = date('Y-m-d H:i:s');
    echo "[{$timestamp}] Escalation complete: {$count} ticket(s) escalated.\n";

} catch (PDOException $e) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[{$timestamp}] ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
