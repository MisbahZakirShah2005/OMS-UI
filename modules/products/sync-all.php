<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../integrations/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/product.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);

if ($companyId <= 0) {
    set_flash('error', 'Company session not found.');
    redirect(BASE_URL . '/product.php');
}

try {
    /*
    |--------------------------------------------------------------------------
    | GET ALL ACTIVE INTEGRATIONS
    |--------------------------------------------------------------------------
    */
    $stmt = $pdo->prepare("
        SELECT id, integration_name, integration_type, status
        FROM integrations
        WHERE company_id = ?
          AND status = 'active'
        ORDER BY id DESC
    ");
    $stmt->execute([$companyId]);
    $integrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($integrations)) {
        set_flash('error', 'No active integrations found for product sync.');
        redirect(BASE_URL . '/product.php');
    }

    $queuedCount = 0;
    $skippedCount = 0;

    foreach ($integrations as $integration) {
        $integrationId = (int)$integration['id'];

        /*
        |--------------------------------------------------------------------------
        | AVOID DUPLICATE QUEUED / RUNNING JOBS
        |--------------------------------------------------------------------------
        */
        $checkStmt = $pdo->prepare("
            SELECT id
            FROM sync_jobs
            WHERE company_id = ?
              AND integration_id = ?
              AND job_type = 'import_products'
              AND status IN ('queued', 'running', 'retrying', 'processing')
            LIMIT 1
        ");
        $checkStmt->execute([$companyId, $integrationId]);

        if ($checkStmt->fetchColumn()) {
            $skippedCount++;
            continue;
        }

        queueIntegrationJob(
            $pdo,
            $companyId,
            $integrationId,
            'import_products',
            [
                'source' => 'products_page_bulk_sync',
                'integration_type' => $integration['integration_type'],
                'integration_name' => $integration['integration_name'],
            ]
        );

        $queuedCount++;
    }

    if ($queuedCount > 0 && $skippedCount > 0) {
        set_flash(
            'success',
            "Product sync queued for {$queuedCount} integration(s). {$skippedCount} skipped because jobs were already queued/running."
        );
    } elseif ($queuedCount > 0) {
        set_flash(
            'success',
            "Product sync queued for {$queuedCount} active integration(s)."
        );
    } else {
        set_flash(
            'error',
            'All active integrations already have queued/running product sync jobs.'
        );
    }

} catch (Throwable $e) {
    set_flash('error', 'Failed to queue sync-all products: ' . $e->getMessage());
}

redirect(BASE_URL . '/product.php');