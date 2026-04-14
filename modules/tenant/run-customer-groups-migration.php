<?php
// modules/tenant/run-customer-groups-migration.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/update-tenant-tables.php';

try {
    $stmt = $pdo->query("
        SELECT id, company_name, db_name
        FROM companies
        WHERE status = 'active'
        AND db_name IS NOT NULL
        AND db_name != ''
    ");

    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($companies as $company) {
        $tenantPdo = getTenantConnection($company['db_name']);
        updateTenantTables($tenantPdo);
        echo "Updated tenant DB: " . htmlspecialchars($company['db_name']) . "<br>";
    }

    echo "<br>Customer groups migration completed successfully.";

} catch (Throwable $e) {
    die("Migration failed: " . $e->getMessage());
}