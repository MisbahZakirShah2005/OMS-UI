<?php
// modules/integrations/toggle-status.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/integrations.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);
$integrationId = (int)($_POST['integration_id'] ?? 0);

if ($companyId <= 0 || $integrationId <= 0) {
    set_flash('error', 'Invalid integration request.');
    redirect(BASE_URL . '/integrations.php');
}

try {

    // Get current status from DB
    $stmt = $pdo->prepare("
        SELECT status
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

    $currentStatus = $integration['status'];
    $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';

    $updateStmt = $pdo->prepare("
        UPDATE integrations
        SET status = :status,
            updated_at = NOW()
        WHERE id = :id
          AND company_id = :company_id
    ");

    $updateStmt->execute([
        ':status' => $newStatus,
        ':id' => $integrationId,
        ':company_id' => $companyId,
    ]);

    set_flash('success', 'Integration status updated successfully.');
    redirect(BASE_URL . '/integrations.php');

} catch (Throwable $e) {

    set_flash('error', 'Failed to update integration status: ' . $e->getMessage());
    redirect(BASE_URL . '/integrations.php');

}