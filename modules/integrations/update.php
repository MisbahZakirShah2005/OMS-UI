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
    set_flash('error', 'Invalid integration update request.');
    redirect(BASE_URL . '/integrations.php');
}

$integrationName = clean_input($_POST['integration_name'] ?? '');
$storeName = clean_input($_POST['store_name'] ?? '');
$storeUrl = trim($_POST['store_url'] ?? '');
$externalStoreId = clean_input($_POST['external_store_id'] ?? '');
$authType = clean_input($_POST['auth_type'] ?? 'api_key');

if ($integrationName === '') {
    set_flash('error', 'Integration name is required.');
    redirect(BASE_URL . '/integrations.php');
}

if ($storeUrl !== '' && !filter_var($storeUrl, FILTER_VALIDATE_URL)) {
    set_flash('error', 'Invalid store URL.');
    redirect(BASE_URL . '/integrations.php');
}

try {
    $stmt = $pdo->prepare("
        UPDATE integrations
        SET integration_name = :integration_name,
            store_name = :store_name,
            store_url = :store_url,
            external_store_id = :external_store_id,
            auth_type = :auth_type,
            updated_at = NOW()
        WHERE id = :id
          AND company_id = :company_id
        LIMIT 1
    ");

    $stmt->execute([
        ':integration_name' => $integrationName,
        ':store_name' => $storeName !== '' ? $storeName : null,
        ':store_url' => $storeUrl !== '' ? $storeUrl : null,
        ':external_store_id' => $externalStoreId !== '' ? $externalStoreId : null,
        ':auth_type' => $authType,
        ':id' => $integrationId,
        ':company_id' => $companyId,
    ]);

    set_flash('success', 'Integration updated successfully.');
    redirect(BASE_URL . '/integrations.php');
} catch (Throwable $e) {
    set_flash('error', 'Failed to update integration: ' . $e->getMessage());
    redirect(BASE_URL . '/integrations.php');
}