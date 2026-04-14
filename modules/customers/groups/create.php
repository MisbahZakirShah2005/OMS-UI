<?php
// modules/customers/groups/create.php

require_once __DIR__ . '/../../../config/app.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../includes/functions.php';
require_once __DIR__ . '/../../../includes/auth.php';
require_once __DIR__ . '/../../../config/tenant-database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/customer-groups.php');
}

$tenantDbName = $_SESSION['tenant_db'] ?? '';

if ($tenantDbName === '') {
    set_flash('error', 'Tenant database not found.');
    redirect(BASE_URL . '/customer-groups.php');
}

$tenantPdo = getTenantConnection($tenantDbName);

$name = clean_input($_POST['name'] ?? '');
$description = clean_input($_POST['description'] ?? '');
$groupType = clean_input($_POST['group_type'] ?? 'static');
$color = clean_input($_POST['color'] ?? '');

if ($name === '') {
    set_flash('error', 'Group name is required.');
    redirect(BASE_URL . '/customer-groups.php');
}

$slug = strtolower(trim($name));
$slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
$slug = trim($slug, '-');

try {
    $stmt = $tenantPdo->prepare("
        INSERT INTO customer_groups (
            name,
            slug,
            description,
            group_type,
            color,
            status,
            created_at,
            updated_at
        ) VALUES (
            :name,
            :slug,
            :description,
            :group_type,
            :color,
            'active',
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        ':name' => $name,
        ':slug' => $slug,
        ':description' => $description !== '' ? $description : null,
        ':group_type' => in_array($groupType, ['static', 'dynamic'], true) ? $groupType : 'static',
        ':color' => $color !== '' ? $color : null,
    ]);

    set_flash('success', 'Customer group created successfully.');
    redirect(BASE_URL . '/customer-groups.php');

} catch (Throwable $e) {
    set_flash('error', 'Failed to create group: ' . $e->getMessage());
    redirect(BASE_URL . '/customer-groups.php');
}