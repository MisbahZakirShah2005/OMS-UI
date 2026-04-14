<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

require_once __DIR__ . '/../integrations/helpers.php';
require_once __DIR__ . '/../integrations/platform-router.php';
require_once __DIR__ . '/../integrations/product-normalizer.php';
require_once __DIR__ . '/../integrations/product-saver.php';
require_once __DIR__ . '/../integrations/sync-logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/product.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);
$integrationId = (int)($_POST['integration_id'] ?? 0);

if ($companyId <= 0 || $integrationId <= 0) {
    set_flash('error', 'Invalid sync request.');
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| LOAD INTEGRATION
|--------------------------------------------------------------------------
*/
$integrationStmt = $pdo->prepare("
    SELECT *
    FROM integrations
    WHERE id = ?
      AND company_id = ?
    LIMIT 1
");
$integrationStmt->execute([$integrationId, $companyId]);
$integration = $integrationStmt->fetch(PDO::FETCH_ASSOC);

if (!$integration) {
    set_flash('error', 'Integration not found.');
    redirect(BASE_URL . '/product.php');
}

if (($integration['status'] ?? '') !== 'active') {
    set_flash('error', 'Only active integrations can be synced.');
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| LOAD COMPANY
|--------------------------------------------------------------------------
*/
$companyStmt = $pdo->prepare("
    SELECT id, company_name, db_name
    FROM companies
    WHERE id = ?
    LIMIT 1
");
$companyStmt->execute([$companyId]);
$company = $companyStmt->fetch(PDO::FETCH_ASSOC);

if (!$company || empty($company['db_name'])) {
    set_flash('error', 'Company database not found.');
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| RESOLVE TENANT PDO
|--------------------------------------------------------------------------
*/
function resolveTenantPdoForSync(array $company): PDO
{
    global $tenantPdo;

    $dbName = $company['db_name'] ?? '';

    if ($dbName === '') {
        throw new RuntimeException('Tenant database name missing.');
    }

    if (function_exists('getTenantPdo')) {
        return getTenantPdo($dbName);
    }

    if (function_exists('tenantPdo')) {
        return tenantPdo($dbName);
    }

    if (isset($tenantPdo) && $tenantPdo instanceof PDO) {
        return $tenantPdo;
    }

    $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
    $port = defined('DB_PORT') ? DB_PORT : '3306';
    $user = defined('DB_USERNAME') ? DB_USERNAME : (defined('DB_USER') ? DB_USER : 'root');
    $pass = defined('DB_PASSWORD') ? DB_PASSWORD : (defined('DB_PASS') ? DB_PASS : '');

    return new PDO(
        "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}

try {
    $tenantPdo = resolveTenantPdoForSync($company);
} catch (Throwable $e) {
    set_flash('error', 'Tenant DB connection failed: ' . $e->getMessage());
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| SYNC EXECUTION
|--------------------------------------------------------------------------
*/
$totalFetched = 0;
$totalProcessed = 0;
$totalSuccess = 0;
$totalFailed = 0;

try {
    $rawProducts = fetchPlatformProducts($pdo, $integration);

    if (!is_array($rawProducts)) {
        throw new RuntimeException('Invalid platform response while fetching products.');
    }

    $totalFetched = count($rawProducts);

    foreach ($rawProducts as $rawProduct) {
        try {
            $normalizedRows = normalizePlatformProduct(
                (string)$integration['integration_type'],
                $rawProduct
            );

            if (!is_array($normalizedRows) || empty($normalizedRows)) {
                continue;
            }

            foreach ($normalizedRows as $row) {
                $totalProcessed++;

                if (!is_array($row)) {
                    continue;
                }

                saveNormalizedProduct($tenantPdo, $integration, $row);
                $totalSuccess++;
            }
        } catch (Throwable $e) {
            $totalFailed++;

            logFailedApiRequest(
                $pdo,
                (int)$companyId,
                (int)$integration['id'],
                'channel',
                'import_products',
                null,
                $rawProduct,
                null,
                null,
                $e->getMessage()
            );
        }
    }

    updateIntegrationLastSync($pdo, (int)$integration['id']);

    updateSyncState(
        $pdo,
        (int)$integration['id'],
        'products',
        null,
        null,
        [
            'fetched' => $totalFetched,
            'processed' => $totalProcessed,
            'success' => $totalSuccess,
            'failed' => $totalFailed,
            'integration_type' => $integration['integration_type'],
            'synced_from' => 'products_page',
        ]
    );

    set_flash(
        'success',
        "Product sync completed. Fetched: {$totalFetched}, Processed: {$totalProcessed}, Success: {$totalSuccess}, Failed: {$totalFailed}"
    );
} catch (Throwable $e) {
    logFailedApiRequest(
        $pdo,
        (int)$companyId,
        (int)$integration['id'],
        'channel',
        'import_products',
        null,
        null,
        null,
        null,
        $e->getMessage()
    );

    set_flash('error', 'Product sync failed: ' . $e->getMessage());
}

redirect(BASE_URL . '/product.php');