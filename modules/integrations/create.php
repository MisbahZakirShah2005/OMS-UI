<?php
// modules/integrations/create.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/integrations.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);

if ($companyId <= 0) {
    set_flash('error', 'Company session not found.');
    redirect(BASE_URL . '/integrations.php');
}

$integrationType = clean_input($_POST['integration_type'] ?? '');
$integrationName = clean_input($_POST['integration_name'] ?? '');
$storeName = clean_input($_POST['store_name'] ?? '');
$storeUrl = trim($_POST['store_url'] ?? '');
$externalStoreId = clean_input($_POST['external_store_id'] ?? '');
$authType = clean_input($_POST['auth_type'] ?? 'api_key');

$apiKey = trim($_POST['credential_api_key'] ?? '');
$apiSecret = trim($_POST['credential_api_secret'] ?? '');
$accessToken = trim($_POST['credential_access_token'] ?? '');
$webhookSecret = trim($_POST['credential_webhook_secret'] ?? '');

$allowedTypes = [
    'shopify',
    'woocommerce',
    'daraz',
    'courier_leopard',
    'courier_trax',
    'courier_tcs',
    'courier_blueex',
    'custom'
];

$allowedAuthTypes = ['oauth', 'api_key', 'basic', 'token', 'custom'];

if (!in_array($integrationType, $allowedTypes, true)) {
    set_flash('error', 'Invalid integration type.');
    redirect(BASE_URL . '/integrations.php');
}

if ($integrationName === '') {
    set_flash('error', 'Integration name is required.');
    redirect(BASE_URL . '/integrations.php');
}

if (!in_array($authType, $allowedAuthTypes, true)) {
    set_flash('error', 'Invalid auth type.');
    redirect(BASE_URL . '/integrations.php');
}

if ($storeUrl !== '' && !filter_var($storeUrl, FILTER_VALIDATE_URL)) {
    set_flash('error', 'Invalid store URL.');
    redirect(BASE_URL . '/integrations.php');
}

// Platform-specific validation
if ($integrationType === 'woocommerce') {
    if ($storeUrl === '' || $apiKey === '' || $apiSecret === '') {
        set_flash('error', 'WooCommerce requires store URL, consumer key and consumer secret.');
        redirect(BASE_URL . '/integrations.php');
    }
}

if ($integrationType === 'shopify') {
    if ($storeUrl === '' || $accessToken === '') {
        set_flash('error', 'Shopify requires store URL and access token.');
        redirect(BASE_URL . '/integrations.php');
    }
}

if ($integrationType === 'daraz') {
    if ($apiKey === '' || $apiSecret === '') {
        set_flash('error', 'Daraz requires API key and API secret.');
        redirect(BASE_URL . '/integrations.php');
    }
}

try {
    // Duplicate integration check
    $checkStmt = $pdo->prepare("
        SELECT id
        FROM integrations
        WHERE company_id = :company_id
          AND integration_type = :integration_type
          AND (
                store_url = :store_url
                OR (store_url IS NULL AND :store_url IS NULL)
              )
        LIMIT 1
    ");
    $checkStmt->execute([
        ':company_id' => $companyId,
        ':integration_type' => $integrationType,
        ':store_url' => $storeUrl !== '' ? $storeUrl : null,
    ]);

    if ($checkStmt->fetch()) {
        set_flash('error', 'This integration already exists for your company.');
        redirect(BASE_URL . '/integrations.php');
    }

    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO integrations (
            company_id,
            integration_type,
            integration_name,
            store_name,
            store_url,
            external_store_id,
            auth_type,
            status,
            last_sync_at,
            created_at,
            updated_at
        ) VALUES (
            :company_id,
            :integration_type,
            :integration_name,
            :store_name,
            :store_url,
            :external_store_id,
            :auth_type,
            'active',
            NULL,
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        ':company_id' => $companyId,
        ':integration_type' => $integrationType,
        ':integration_name' => $integrationName,
        ':store_name' => $storeName !== '' ? $storeName : null,
        ':store_url' => $storeUrl !== '' ? $storeUrl : null,
        ':external_store_id' => $externalStoreId !== '' ? $externalStoreId : null,
        ':auth_type' => $authType,
    ]);

    $integrationId = (int)$pdo->lastInsertId();

    // Save credentials platform-wise
    if ($integrationType === 'woocommerce') {
        saveIntegrationCredential($pdo, $integrationId, 'consumer_key', $apiKey);
        saveIntegrationCredential($pdo, $integrationId, 'consumer_secret', $apiSecret);
    } elseif ($integrationType === 'shopify') {
        saveIntegrationCredential($pdo, $integrationId, 'access_token', $accessToken);
    } elseif ($integrationType === 'daraz') {
        saveIntegrationCredential($pdo, $integrationId, 'api_key', $apiKey);
        saveIntegrationCredential($pdo, $integrationId, 'api_secret', $apiSecret);
        saveIntegrationCredential($pdo, $integrationId, 'access_token', $accessToken);
    } else {
        saveIntegrationCredential($pdo, $integrationId, 'api_key', $apiKey);
        saveIntegrationCredential($pdo, $integrationId, 'api_secret', $apiSecret);
        saveIntegrationCredential($pdo, $integrationId, 'access_token', $accessToken);
    }

    if ($webhookSecret !== '') {
        saveIntegrationCredential($pdo, $integrationId, 'webhook_secret', $webhookSecret);
    }

    queueIntegrationJob($pdo, $companyId, $integrationId, 'initial_import', [
        'source' => 'manual_create',
        'integration_type' => $integrationType,
        'sync_products' => true,
        'sync_orders' => false,
        'sync_customers' => false,
    ]);

    $pdo->commit();

    set_flash('success', 'Integration created and initial sync queued successfully.');
    redirect(BASE_URL . '/integrations.php');

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    set_flash('error', 'Failed to create integration: ' . $e->getMessage());
    redirect(BASE_URL . '/integrations.php');
}