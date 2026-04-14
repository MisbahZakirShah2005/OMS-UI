<?php
// modules/customers/update.php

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
$name = clean_input($_POST['name'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$city = clean_input($_POST['city'] ?? '');
$country = clean_input($_POST['country'] ?? '');

if ($customerId <= 0 || $name === '') {
    set_flash('error', 'Invalid customer data.');
    redirect(BASE_URL . '/customer.php');
}

try {
    $tenantPdo->beginTransaction();

    $stmt = $tenantPdo->prepare("
        UPDATE customers
        SET name = :name,
            email = :email,
            phone = :phone,
            updated_at = NOW()
        WHERE id = :id
    ");

    $stmt->execute([
        ':id' => $customerId,
        ':name' => $name,
        ':email' => $email !== '' ? $email : null,
        ':phone' => $phone !== '' ? $phone : null,
    ]);

    $checkAddress = $tenantPdo->prepare("
        SELECT id
        FROM customer_addresses
        WHERE customer_id = :customer_id AND is_default = 1
        LIMIT 1
    ");
    $checkAddress->execute([
        ':customer_id' => $customerId
    ]);
    $existingAddressId = $checkAddress->fetchColumn();

    if ($existingAddressId) {
        $updateAddress = $tenantPdo->prepare("
            UPDATE customer_addresses
            SET full_name = :full_name,
                phone = :phone,
                city = :city,
                country = :country,
                updated_at = NOW()
            WHERE id = :id
        ");

        $updateAddress->execute([
            ':id' => $existingAddressId,
            ':full_name' => $name,
            ':phone' => $phone !== '' ? $phone : null,
            ':city' => $city !== '' ? $city : null,
            ':country' => $country !== '' ? $country : null,
        ]);
    } else {
        $insertAddress = $tenantPdo->prepare("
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
                '-',
                :city,
                :country,
                1,
                NOW(),
                NOW()
            )
        ");

        $insertAddress->execute([
            ':customer_id' => $customerId,
            ':full_name' => $name,
            ':phone' => $phone !== '' ? $phone : null,
            ':city' => $city !== '' ? $city : null,
            ':country' => $country !== '' ? $country : null,
        ]);
    }

    $tenantPdo->commit();

    set_flash('success', 'Customer updated successfully.');
    redirect(BASE_URL . '/customer.php');

} catch (Throwable $e) {
    if ($tenantPdo->inTransaction()) {
        $tenantPdo->rollBack();
    }

    set_flash('error', 'Failed to update customer: ' . $e->getMessage());
    redirect(BASE_URL . '/customer.php');
}