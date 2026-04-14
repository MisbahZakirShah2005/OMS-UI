<?php
// modules/customers/groups/assign.php

require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/functions.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_once __DIR__ . '/../../../config/tenant-database.php';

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
$groupId = (int)($_POST['group_id'] ?? 0);

if ($customerId <= 0 || $groupId <= 0) {
    set_flash('error', 'Invalid customer or group.');
    redirect(BASE_URL . '/customer.php');
}

try {
    // check customer exists
    $checkCustomer = $tenantPdo->prepare("SELECT id FROM customers WHERE id = ? LIMIT 1");
    $checkCustomer->execute([$customerId]);

    if (!$checkCustomer->fetchColumn()) {
        set_flash('error', 'Customer not found.');
        redirect(BASE_URL . '/customer.php');
    }

    // check group exists
    $checkGroup = $tenantPdo->prepare("SELECT id FROM customer_groups WHERE id = ? LIMIT 1");
    $checkGroup->execute([$groupId]);

    if (!$checkGroup->fetchColumn()) {
        set_flash('error', 'Customer group not found.');
        redirect(BASE_URL . '/customer.php');
    }

    // insert ignore duplicate
    $stmt = $tenantPdo->prepare("
        INSERT INTO customer_group_members (group_id, customer_id, created_at)
        VALUES (:group_id, :customer_id, NOW())
    ");

    $stmt->execute([
        ':group_id' => $groupId,
        ':customer_id' => $customerId,
    ]);

    set_flash('success', 'Customer assigned to group successfully.');
    redirect(BASE_URL . '/customer.php');

} catch (Throwable $e) {
    // duplicate entry handle
    if (str_contains($e->getMessage(), 'Duplicate')) {
        set_flash('error', 'This customer is already assigned to the selected group.');
    } else {
        set_flash('error', 'Failed to assign group: ' . $e->getMessage());
    }

    redirect(BASE_URL . '/customer.php');
}