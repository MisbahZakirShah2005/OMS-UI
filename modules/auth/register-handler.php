<?php
// modules/auth/register-handler.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../tenant/create-tenant-database.php';
require_once __DIR__ . '/../tenant/create-tenant-tables.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/registration.php');
}

$fullName        = clean_input($_POST['fullName'] ?? '');
$email           = clean_input($_POST['email'] ?? '');
$phone           = clean_input($_POST['phone'] ?? '');
$companyName     = clean_input($_POST['companyName'] ?? '');
$subdomainInput  = clean_input($_POST['companySubdomain'] ?? '');
$password        = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';
$termsAccepted   = isset($_POST['terms']);

set_old([
    'fullName'         => $fullName,
    'email'            => $email,
    'phone'            => $phone,
    'companyName'      => $companyName,
    'companySubdomain' => $subdomainInput,
]);

$errors = [];

/*
|--------------------------------------------------------------------------
| VALIDATION
|--------------------------------------------------------------------------
*/
if ($fullName === '') {
    $errors[] = 'Full name is required.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email is required.';
}

if ($phone === '') {
    $errors[] = 'Phone number is required.';
}

if ($companyName === '') {
    $errors[] = 'Company name is required.';
}

$companySubdomain = strtolower(trim($subdomainInput));

if ($companySubdomain === '') {
    $errors[] = 'Company subdomain is required.';
} elseif (!preg_match('/^(?!-)[a-z0-9-]{3,63}(?<!-)$/', $companySubdomain)) {
    $errors[] = 'Subdomain must be 3 to 63 characters and contain only lowercase letters, numbers, and hyphens.';
}

if ($password === '') {
    $errors[] = 'Password is required.';
} elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
    $errors[] = 'Password must be at least 8 characters long and contain at least 1 uppercase letter and 1 number.';
}

if ($confirmPassword === '') {
    $errors[] = 'Confirm password is required.';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Password and confirm password do not match.';
}

if (!$termsAccepted) {
    $errors[] = 'Please accept Terms and Privacy Policy.';
}

if (!empty($errors)) {
    set_flash('error', implode('<br>', $errors));
    redirect(BASE_URL . '/registration.php');
}

$tenantDbName = 'tenant_' . $companySubdomain;
$fullDomain   = $companySubdomain . '.' . ROOT_DOMAIN;
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {
    /*
    |--------------------------------------------------------------------------
    | CHECK EXISTING COMPANY / SUBDOMAIN
    |--------------------------------------------------------------------------
    */
    $checkStmt = $pdo->prepare("
        SELECT id 
        FROM companies 
        WHERE subdomain = ? 
        LIMIT 1
    ");
    $checkStmt->execute([$companySubdomain]);

    if ($checkStmt->fetch()) {
        set_flash('error', 'This subdomain is already taken.');
        redirect(BASE_URL . '/registration.php');
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE TENANT DATABASE
    |--------------------------------------------------------------------------
    */
    createTenantDatabase($tenantDbName);

    /*
    |--------------------------------------------------------------------------
    | CONNECT TO TENANT DATABASE
    |--------------------------------------------------------------------------
    */
    $tenantPdo = getTenantConnection($tenantDbName);

    /*
    |--------------------------------------------------------------------------
    | CREATE TENANT TABLES
    |--------------------------------------------------------------------------
    */
    createTenantTables($tenantPdo);

    /*
    |--------------------------------------------------------------------------
    | INSERT OWNER USER INTO TENANT DB
    |--------------------------------------------------------------------------
    */
    $tenantUserStmt = $tenantPdo->prepare("
        INSERT INTO users (
            full_name,
            email,
            phone,
            password_hash,
            role,
            status,
            created_at,
            updated_at
        ) VALUES (
            :full_name,
            :email,
            :phone,
            :password_hash,
            :role,
            :status,
            NOW(),
            NOW()
        )
    ");

    $tenantUserStmt->execute([
        ':full_name'     => $fullName,
        ':email'         => $email,
        ':phone'         => $phone,
        ':password_hash' => $passwordHash,
        ':role'          => 'owner',
        ':status'        => 'active',
    ]);

    /*
    |--------------------------------------------------------------------------
    | INSERT DEFAULT SETTINGS INTO TENANT DB
    |--------------------------------------------------------------------------
    */
    $tenantSettingsStmt = $tenantPdo->prepare("
        INSERT INTO settings (
            company_name,
            company_email,
            company_phone,
            company_subdomain,
            created_at,
            updated_at
        ) VALUES (
            :company_name,
            :company_email,
            :company_phone,
            :company_subdomain,
            NOW(),
            NOW()
        )
    ");

    $tenantSettingsStmt->execute([
        ':company_name'      => $companyName,
        ':company_email'     => $email,
        ':company_phone'     => $phone,
        ':company_subdomain' => $companySubdomain,
    ]);

    /*
    |--------------------------------------------------------------------------
    | SAVE COMPANY INTO MASTER DB
    |--------------------------------------------------------------------------
    */
    $pdo->beginTransaction();

    $companyStmt = $pdo->prepare("
        INSERT INTO companies (
            company_name,
            subdomain,
            full_domain,
            db_name,
            status,
            created_at,
            updated_at
        ) VALUES (
            :company_name,
            :subdomain,
            :full_domain,
            :db_name,
            :status,
            NOW(),
            NOW()
        )
    ");

    $companyStmt->execute([
        ':company_name' => $companyName,
        ':subdomain'    => $companySubdomain,
        ':full_domain'  => $fullDomain,
        ':db_name'      => $tenantDbName,
        ':status'       => 'active',
    ]);

    $companyId = (int) $pdo->lastInsertId();

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL: SAVE OWNER USER IN MASTER DB TOO
    | Sirf tab agar aap master users table ko rakhna chahte ho
    |--------------------------------------------------------------------------
    */
    $masterUserStmt = $pdo->prepare("
        INSERT INTO users (
            company_id,
            full_name,
            email,
            phone,
            password_hash,
            role,
            status,
            created_at,
            updated_at
        ) VALUES (
            :company_id,
            :full_name,
            :email,
            :phone,
            :password_hash,
            :role,
            :status,
            NOW(),
            NOW()
        )
    ");

    $masterUserStmt->execute([
        ':company_id'    => $companyId,
        ':full_name'     => $fullName,
        ':email'         => $email,
        ':phone'         => $phone,
        ':password_hash' => $passwordHash,
        ':role'          => 'owner',
        ':status'        => 'active',
    ]);

    $pdo->commit();

    clear_old();
    set_flash('success', 'Registration successful. Please login to continue.');

    if (defined('LOCAL_ENV') && LOCAL_ENV === true) {
        redirect(BASE_URL . '/login.php?tenant=' . urlencode($companySubdomain));
    }

    redirect('https://' . $fullDomain . '/login.php');

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL CLEANUP
    |--------------------------------------------------------------------------
    | Agar company master DB me insert fail ho jaye, to tenant DB orphan ho sakta hai.
    | Future me DROP DATABASE cleanup bhi add kar sakte hain.
    |--------------------------------------------------------------------------
    */

    set_flash('error', 'Registration failed: ' . $e->getMessage());
    redirect(BASE_URL . '/registration.php');
}