<?php
// modules/company/domain-check.php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/index.php');
}

$domainName = clean_input($_POST['domainName'] ?? '');
$domainName = strtolower(trim($domainName));

if ($domainName === '') {
    set_flash('error', 'Please enter your company domain.');
    redirect(BASE_URL . '/index.php');
}

// proper validation
if (!preg_match('/^(?!-)[a-z0-9-]{3,63}(?<!-)$/', $domainName)) {
    set_flash('error', 'Invalid company domain format.');
    redirect(BASE_URL . '/index.php');
}

$stmt = $pdo->prepare("
    SELECT id, company_name, subdomain, db_name
    FROM companies
    WHERE subdomain = ? AND status = 'active'
    LIMIT 1
");
$stmt->execute([$domainName]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    set_flash('error', 'Company domain not found.');
    redirect(BASE_URL . '/index.php');
}

// local environment
if (defined('LOCAL_ENV') && LOCAL_ENV === true) {
    redirect(BASE_URL . '/login.php?tenant=' . urlencode($company['subdomain']));
}

// live environment
redirect('https://' . $company['subdomain'] . '.' . ROOT_DOMAIN . '/login.php');