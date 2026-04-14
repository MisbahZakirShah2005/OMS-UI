<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/platform-router.php';
require_once __DIR__ . '/product-saver.php';
require_once __DIR__ . '/sync-logger.php';
require_once __DIR__ . '/product-normalizer.php';

$integrationId = isset($_GET['integration_id']) ? (int) $_GET['integration_id'] : 0;

if (!$integrationId) {
    exit('Integration ID missing');
}

$integration = getIntegrationById($integrationId);

if (!$integration) {
    exit('Integration not found');
}

$company = getCompanyById($integration['company_id']);

if (!$company) {
    exit('Company not found');
}

$tenantPdo = getTenantPdoByDbName($company['db_name']);

$products = fetchPlatformProducts($integration);

$total = 0;
$success = 0;
$failed = 0;

foreach ($products as $rawProduct) {
    $total++;

    try {
        $normalizedRows = normalizePlatformProduct($integration['integration_type'], $rawProduct);

        foreach ($normalizedRows as $row) {
            saveNormalizedProduct($tenantPdo, $integration, $row);
            $success++;
        }
    } catch (Throwable $e) {
        $failed++;
        logFailedApiRequest($integration, 'import_products', $e->getMessage(), $rawProduct);
    }
}

updateIntegrationLastSync($integrationId);
echo "Total: {$total}, Success: {$success}, Failed: {$failed}";