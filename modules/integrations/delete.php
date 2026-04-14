<?php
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
    set_flash('error', 'Invalid integration delete request.');
    redirect(BASE_URL . '/integrations.php');
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        SELECT id
        FROM integrations
        WHERE id = :id
          AND company_id = :company_id
        LIMIT 1
    ");
    $stmt->execute([
        ':id' => $integrationId,
        ':company_id' => $companyId,
    ]);

    if (!$stmt->fetchColumn()) {
        throw new RuntimeException('Integration not found.');
    }

    $stmt = $pdo->prepare("DELETE FROM integration_credentials WHERE integration_id = ?");
    $stmt->execute([$integrationId]);

    $stmt = $pdo->prepare("DELETE FROM integration_webhooks WHERE integration_id = ?");
    $stmt->execute([$integrationId]);

    $stmt = $pdo->prepare("DELETE FROM sync_state WHERE integration_id = ?");
    $stmt->execute([$integrationId]);

    $stmt = $pdo->prepare("DELETE FROM sync_jobs WHERE integration_id = ? AND company_id = ?");
    $stmt->execute([$integrationId, $companyId]);

    $stmt = $pdo->prepare("DELETE FROM failed_api_requests WHERE integration_id = ? AND company_id = ?");
    $stmt->execute([$integrationId, $companyId]);

    $stmt = $pdo->prepare("DELETE FROM webhook_logs WHERE integration_id = ? AND company_id = ?");
    $stmt->execute([$integrationId, $companyId]);

    $stmt = $pdo->prepare("DELETE FROM integrations WHERE id = ? AND company_id = ? LIMIT 1");
    $stmt->execute([$integrationId, $companyId]);

    $pdo->commit();

    set_flash('success', 'Integration deleted successfully.');
    redirect(BASE_URL . '/integrations.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', 'Failed to delete integration: ' . $e->getMessage());
    redirect(BASE_URL . '/integrations.php');
}