<?php
// modules/auth/login-handler.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/login.php');
}

$email    = clean_input($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$tenant   = strtolower(trim(clean_input($_POST['tenant'] ?? '')));

set_old([
    'email' => $email
]);

if ($tenant === '') {
    set_flash('error', 'Tenant/store not selected.');
    redirect(BASE_URL . '/index.php');
}

if ($email === '' || $password === '') {
    set_flash('error', 'Email and password are required.');
    redirect(BASE_URL . '/login.php?tenant=' . urlencode($tenant));
}

try {
    /*
    |--------------------------------------------------------------------------
    | STEP 1: FIND COMPANY IN MASTER DB
    |--------------------------------------------------------------------------
    */
    $stmt = $pdo->prepare("
        SELECT id, company_name, subdomain, db_name
        FROM companies
        WHERE subdomain = ? AND status = 'active'
        LIMIT 1
    ");
    $stmt->execute([$tenant]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        set_flash('error', 'Invalid company/store.');
        redirect(BASE_URL . '/index.php');
    }

    if (empty($company['db_name'])) {
        set_flash('error', 'Tenant database not configured.');
        redirect(BASE_URL . '/index.php');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2: CONNECT TO TENANT DB
    |--------------------------------------------------------------------------
    */
    $tenantPdo = getTenantConnection($company['db_name']);

    /*
    |--------------------------------------------------------------------------
    | STEP 3: FIND USER IN TENANT DB
    |--------------------------------------------------------------------------
    */
    $stmt = $tenantPdo->prepare("
        SELECT id, full_name, email, password_hash, role, status
        FROM users
        WHERE email = ? AND status = 'active'
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        set_flash('error', 'Invalid email or password.');
        redirect(BASE_URL . '/login.php?tenant=' . urlencode($tenant));
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 4: VERIFY PASSWORD
    |--------------------------------------------------------------------------
    */
    if (!password_verify($password, $user['password_hash'])) {
        set_flash('error', 'Invalid email or password.');
        redirect(BASE_URL . '/login.php?tenant=' . urlencode($tenant));
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 5: LOGIN SESSION
    |--------------------------------------------------------------------------
    */
    session_regenerate_id(true);

    $_SESSION['user_id']      = $user['id'];
    $_SESSION['company_id']   = $company['id'];
    $_SESSION['company_name'] = $company['company_name'];
    $_SESSION['full_name']    = $user['full_name'];
    $_SESSION['role']         = $user['role'];
    $_SESSION['tenant']       = $company['subdomain'];
    $_SESSION['tenant_db']    = $company['db_name'];
    $_SESSION['logged_in']    = true;

    clear_old();

    redirect(BASE_URL . '/dashboard.php');

} catch (Throwable $e) {
    set_flash('error', 'Login failed: ' . $e->getMessage());
    redirect(BASE_URL . '/login.php?tenant=' . urlencode($tenant));
}