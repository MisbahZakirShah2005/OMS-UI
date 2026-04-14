<?php
// partials/topbar.php

if (!defined('ROOT_DOMAIN')) {
    require_once __DIR__ . '/../config/app.php';
}

// if (session_status() === PHP_SESSION_NONE) {
//     // session_start();
// }

$pageTitle         = $pageTitle ?? 'Dashboard';
$breadcrumbPage    = $breadcrumbPage ?? $pageTitle;
$dateRangeText     = $dateRangeText ?? 'Today';
$notificationCount = $notificationCount ?? 5;

$fullName    = $_SESSION['full_name'] ?? 'System Admin';
$companyName = $_SESSION['company_name'] ?? 'OMS Platform';
$tenant      = $_SESSION['tenant'] ?? '';
$role        = $_SESSION['role'] ?? 'user';

// initials generator
$nameParts = preg_split('/\s+/', trim($fullName));
$initials = '';

if (!empty($nameParts[0])) {
    $initials .= strtoupper(substr($nameParts[0], 0, 1));
}
if (count($nameParts) > 1 && !empty($nameParts[1])) {
    $initials .= strtoupper(substr($nameParts[1], 0, 1));
}
if ($initials === '') {
    $initials = 'SA';
}

$rootDomain = defined('ROOT_DOMAIN') ? ROOT_DOMAIN : 'localhost';
$tenantLabel = $tenant !== '' ? $tenant . '.' . $rootDomain : $rootDomain;
?>

<!-- Left: Hamburger + Title -->
<div class="header-left">
    <button class="hamburger-btn" id="hamburgerBtn" title="Toggle Sidebar" type="button">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="page-title-wrap">
        <h1 class="page-title" id="pageTitle"><?= htmlspecialchars($pageTitle) ?></h1>
        <p class="page-breadcrumb">
            <span>Home</span> / <span id="breadcrumbPage"><?= htmlspecialchars($breadcrumbPage) ?></span>
        </p>
    </div>
</div>

<!-- Right: Search + Date + Export -->
<div class="header-right">

    <!-- Search Bar -->
    <div class="search-bar">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input
            type="text"
            class="search-input"
            placeholder="Search orders, customers..."
            id="searchInput"
            autocomplete="off"
        >
        <span class="search-shortcut">⌘K</span>
    </div>

    <!-- Date Range Selector -->
    <div class="date-range-selector" id="dateRangeSelector" title="Current date filter">
        <i class="fa-regular fa-calendar"></i>
        <span class="date-range-text" id="dateRangeText"><?= htmlspecialchars($dateRangeText) ?></span>
        <i class="fa-solid fa-chevron-down date-caret"></i>

        <!-- Dropdown -->
        <div class="date-dropdown" id="dateDropdown">
            <ul>
                <li class="date-option <?= $dateRangeText === 'Today' ? 'active' : '' ?>" data-range="today">Today</li>
                <li class="date-option <?= $dateRangeText === 'Last 7 Days' ? 'active' : '' ?>" data-range="7days">Last 7 Days</li>
                <li class="date-option <?= $dateRangeText === 'Last 30 Days' ? 'active' : '' ?>" data-range="30days">Last 30 Days</li>
                <li class="date-option <?= $dateRangeText === 'This Quarter' ? 'active' : '' ?>" data-range="quarter">This Quarter</li>
                <li class="date-option" data-range="custom">Custom Range</li>
            </ul>
        </div>
    </div>

    <!-- Export Button -->
    <button class="btn btn-export" type="button" id="exportBtn" title="Export current data">
        <i class="fa-solid fa-file-arrow-down"></i>
        <span>Export</span>
    </button>

    <!-- Notifications -->
    <button class="icon-btn notification-btn" title="Notifications" type="button" id="notificationBtn">
        <i class="fa-solid fa-bell"></i>
        <?php if ((int)$notificationCount > 0): ?>
            <span class="notif-badge"><?= (int)$notificationCount ?></span>
        <?php endif; ?>
    </button>

    <!-- Header User -->
    <div
        class="header-user"
        style="display:flex; align-items:center; gap:10px;"
        title="<?= htmlspecialchars($fullName) ?> | <?= htmlspecialchars($companyName) ?> | <?= htmlspecialchars($tenantLabel) ?>"
    >
        <div class="header-user-meta" style="text-align:right; line-height:1.2;">
            <div style="font-weight:600; font-size:14px;"><?= htmlspecialchars($fullName) ?></div>
            <div style="font-size:12px; opacity:.75;">
                <?= htmlspecialchars($role) ?> · <?= htmlspecialchars($companyName) ?>
            </div>
        </div>

        <div class="header-avatar">
            <?= htmlspecialchars($initials) ?>
        </div>
    </div>
</div>