<?php
// modules/customers/delete.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/tenant-database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/customer.php');
}

$tenantDbName = $_SESSION['tenant_db'] ?? '';

if ($tenantDbName === '') {
    set_flash('error', 'Tenant database not found.');
    redirect(BASE_URL . '/customer.php');
}

$tenantPdo = getTenantConnection($tenantDbName);

$customerId = (int)($_POST['customer_id'] ?? 0);

if ($customerId <= 0) {
    set_flash('error', 'Invalid customer.');
    redirect(BASE_URL . '/customer.php');
}

try {
    $stmt = $tenantPdo->prepare("
        DELETE FROM customers
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $customerId
    ]);

    set_flash('success', 'Customer deleted successfully.');
    redirect(BASE_URL . '/customer.php');

} catch (Throwable $e) {
    set_flash('error', 'Failed to delete customer: ' . $e->getMessage());
    redirect(BASE_URL . '/customer.php');
}