<?php
// modules/customers/create.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/customer.php');
}

$tenantDbName = $_SESSION['tenant_db'] ?? '';

if ($tenantDbName === '') {
    set_flash('error', 'Tenant database not found.');
    redirect(BASE_URL . '/customer.php');
}

$tenantPdo = getTenantConnection($tenantDbName);

$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$country = clean_input($_POST['country'] ?? '');
$city = clean_input($_POST['city'] ?? '');
$addressLine1 = clean_input($_POST['address_line_1'] ?? '');

if ($name === '') {
    set_flash('error', 'Customer name is required.');
    redirect(BASE_URL . '/customer.php');
}

try {
    $tenantPdo->beginTransaction();

    $stmt = $tenantPdo->prepare("
        INSERT INTO customers (
            name,
            email,
            phone,
            created_at,
            updated_at
        ) VALUES (
            :name,
            :email,
            :phone,
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        ':name'  => $name,
        ':email' => $email !== '' ? $email : null,
        ':phone' => $phone !== '' ? $phone : null,
    ]);

    $customerId = (int)$tenantPdo->lastInsertId();

    if ($addressLine1 !== '' || $city !== '' || $country !== '') {
        $addressStmt = $tenantPdo->prepare("
            INSERT INTO customer_addresses (
                customer_id,
                address_type,
                full_name,
                phone,
                address_line_1,
                city,
                country,
                is_default,
                created_at,
                updated_at
            ) VALUES (
                :customer_id,
                'shipping',
                :full_name,
                :phone,
                :address_line_1,
                :city,
                :country,
                1,
                NOW(),
                NOW()
            )
        ");

        $addressStmt->execute([
            ':customer_id'    => $customerId,
            ':full_name'      => $name,
            ':phone'          => $phone !== '' ? $phone : null,
            ':address_line_1' => $addressLine1 !== '' ? $addressLine1 : '-',
            ':city'           => $city !== '' ? $city : null,
            ':country'        => $country !== '' ? $country : null,
        ]);
    }

    $tenantPdo->commit();

    set_flash('success', 'Customer added successfully.');
    redirect(BASE_URL . '/customer.php');

} catch (Throwable $e) {
    if ($tenantPdo->inTransaction()) {
        $tenantPdo->rollBack();
    }

    set_flash('error', 'Failed to add customer: ' . $e->getMessage());
    redirect(BASE_URL . '/customer.php');
}