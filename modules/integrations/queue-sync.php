<?php
// modules/integrations/queue-sync.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/integrations.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);
$integrationId = (int)($_POST['integration_id'] ?? 0);
$jobType = clean_input($_POST['job_type'] ?? 'import_products');

$allowedJobTypes = [
    'initial_import',
    'import_products',
    'import_orders',
    'push_inventory',
    'push_fulfillment',
    'fetch_tracking',
    'sync_customers',
    'refresh_auth',
];

if ($companyId <= 0 || $integrationId <= 0) {
    set_flash('error', 'Invalid sync request.');
    redirect(BASE_URL . '/integrations.php');
}

if (!in_array($jobType, $allowedJobTypes, true)) {
    set_flash('error', 'Invalid job type.');
    redirect(BASE_URL . '/integrations.php');
}

try {
    $stmt = $pdo->prepare("
        SELECT id, status
        FROM integrations
        WHERE id = :id
          AND company_id = :company_id
        LIMIT 1
    ");
    $stmt->execute([
        ':id' => $integrationId,
        ':company_id' => $companyId,
    ]);

    $integration = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$integration) {
        set_flash('error', 'Integration not found.');
        redirect(BASE_URL . '/integrations.php');
    }

    if ($integration['status'] !== 'active') {
        set_flash('error', 'Only active integrations can be synced.');
        redirect(BASE_URL . '/integrations.php');
    }

    $checkStmt = $pdo->prepare("
        SELECT id
        FROM sync_jobs
        WHERE company_id = :company_id
          AND integration_id = :integration_id
          AND job_type = :job_type
          AND status IN ('queued', 'running', 'retrying')
        LIMIT 1
    ");
    $checkStmt->execute([
        ':company_id' => $companyId,
        ':integration_id' => $integrationId,
        ':job_type' => $jobType,
    ]);

    if ($checkStmt->fetchColumn()) {
        set_flash('error', 'A similar sync job is already queued or running.');
        redirect(BASE_URL . '/integrations.php');
    }

    queueIntegrationJob($pdo, $companyId, $integrationId, $jobType, [
        'source' => 'manual_queue',
    ]);

    set_flash('success', 'Sync job queued successfully.');
    redirect(BASE_URL . '/integrations.php');

} catch (Throwable $e) {
    set_flash('error', 'Failed to queue sync job: ' . $e->getMessage());
    redirect(BASE_URL . '/integrations.php');
}