<?php
// partials/sidebar.php

if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/app.php';
}

// if (session_status() === PHP_SESSION_NONE) {
//     // session_start();
// }

$currentPage = basename($_SERVER['PHP_SELF']);

$fullName    = $_SESSION['full_name'] ?? 'System Admin';
$role        = $_SESSION['role'] ?? 'Owner';
$companyName = $_SESSION['company_name'] ?? 'OMS Platform';
$tenant      = $_SESSION['tenant'] ?? '';

$rootDomain  = defined('ROOT_DOMAIN') ? ROOT_DOMAIN : 'localhost';
$tenantLabel = $tenant !== '' ? $tenant . '.' . $rootDomain : $rootDomain;

// initials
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

function isActivePage(array $pages, string $currentPage): string
{
    return in_array($currentPage, $pages, true) ? 'active' : '';
}

function isMenuOpen(array $pages, string $currentPage): string
{
    return in_array($currentPage, $pages, true) ? 'open active' : '';
}

$dashboardPages = ['dashboard.php'];

$customerPages = [
    'customer.php',
    'customer-add.php',
    'customer-view.php',
    'customer-edit.php',
    'customer-groups.php',
    'customer-addresses.php'
];

$orderPages = [
    'order.php',
    'order-list.php',
    'order-create.php',
    'order-view.php',
    'order-edit.php',
    'order-status.php',
    'order-cancelled.php',
    'order-returns.php'
];

$productPages = [
    'product.php',
    'product-list.php',
    'product-add.php',
    'product-edit.php',
    'product-view.php',
    'categories.php',
    'brands.php',
    'inventory.php',
    'stock-adjustments.php'
];

$deliveryPages = [
    'delivery.php',
    'shipment.php',
    'tracking.php',
    'couriers.php',
    'manifests.php',
    'pickup-requests.php',
    'return.php'
];

$warehousePages = [
    'warehouse.php',
    'locations.php',
    'packinglist.php',
    'fulfillment.php'
];

$integrationPages = [
    'integrations.php',
    'woocommerce.php',
    'shopify.php',
    'daraz.php',
    'api-logs.php',
    'webhooks.php',
    'sync-jobs.php'
];

$reportPages = [
    'analytics.php',
    'financials.php',
    'risk-alerts.php',
    'sales-report.php',
    'inventory-report.php',
    'shipping-report.php'
];

$settingsPages = [
    'settings.php',
    'company-profile.php',
    'permissions.php',
    'users.php',
    'roles.php',
    'billing.php',
    'system-preferences.php'
];
?>

<div class="sidebar-logo">
    <div class="logo-icon">
        <i class="fa-solid fa-bolt"></i>
    </div>
    <span class="logo-text">OMS<span class="logo-accent">Pro</span></span>
</div>

<!-- Tenant / Company Info -->
<div class="sidebar-tenant-card">
    <div class="tenant-card-top">
        <div class="tenant-avatar"><?= htmlspecialchars($initials) ?></div>
        <div class="tenant-meta">
            <p class="tenant-company"><?= htmlspecialchars($companyName) ?></p>
            <p class="tenant-domain"><?= htmlspecialchars($tenantLabel) ?></p>
        </div>
    </div>
    <div class="tenant-role-wrap">
        <span class="tenant-role-badge"><?= htmlspecialchars(ucfirst($role)) ?></span>
    </div>
</div>

<nav class="sidebar-nav">

    <p class="nav-section-label">MAIN MENU</p>

    <!-- Dashboard -->
    <a href="<?= BASE_URL ?>/dashboard.php" class="nav-item <?= isActivePage($dashboardPages, $currentPage); ?>">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
    </a>

    <!-- Customers -->
    <div class="nav-group <?= isMenuOpen($customerPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($customerPages, $currentPage); ?>">
            <i class="fa-solid fa-users"></i>
            <span>Customers</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/customer.php" class="nav-subitem <?= isActivePage(['customer.php', 'customer-list.php'], $currentPage); ?>">
                Customer List
            </a>
            <!-- <a href="<?= BASE_URL ?>/customer-add.php" class="nav-subitem <?= isActivePage(['customer-add.php'], $currentPage); ?>">
                Add Customer
            </a> -->
            <a href="<?= BASE_URL ?>/customer-groups.php" class="nav-subitem <?= isActivePage(['customer-groups.php'], $currentPage); ?>">
                Customer Groups
            </a>
            <a href="<?= BASE_URL ?>/customer-addresses.php" class="nav-subitem <?= isActivePage(['customer-addresses.php'], $currentPage); ?>">
                Addresses
            </a>
        </div>
    </div>

    <!-- Orders -->
    <div class="nav-group <?= isMenuOpen($orderPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($orderPages, $currentPage); ?>">
            <i class="fa-solid fa-box-open"></i>
            <span>Orders</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/order.php" class="nav-subitem <?= isActivePage(['order.php', 'order-list.php'], $currentPage); ?>">
                All Orders
            </a>
            <a href="<?= BASE_URL ?>/order-create.php" class="nav-subitem <?= isActivePage(['order-create.php'], $currentPage); ?>">
                Create Order
            </a>
            <a href="<?= BASE_URL ?>/order-status.php" class="nav-subitem <?= isActivePage(['order-status.php'], $currentPage); ?>">
                Order Status
            </a>
            <a href="<?= BASE_URL ?>/order-cancelled.php" class="nav-subitem <?= isActivePage(['order-cancelled.php'], $currentPage); ?>">
                Cancelled Orders
            </a>
            <a href="<?= BASE_URL ?>/order-returns.php" class="nav-subitem <?= isActivePage(['order-returns.php'], $currentPage); ?>">
                Order Returns
            </a>
        </div>
    </div>

    <!-- Deliveries -->
    <div class="nav-group <?= isMenuOpen($deliveryPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($deliveryPages, $currentPage); ?>">
            <i class="fa-solid fa-truck-fast"></i>
            <span>Deliveries</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/delivery.php" class="nav-subitem <?= isActivePage(['delivery.php', 'shipment-list.php'], $currentPage); ?>">
                Shipment List
            </a>
            <a href="<?= BASE_URL ?>/shipment.php" class="nav-subitem <?= isActivePage(['shipment.php'], $currentPage); ?>">
                Create Shipment
            </a>
            <a href="<?= BASE_URL ?>/tracking.php" class="nav-subitem <?= isActivePage(['tracking.php'], $currentPage); ?>">
                Tracking
            </a>
            <a href="<?= BASE_URL ?>/couriers.php" class="nav-subitem <?= isActivePage(['couriers.php'], $currentPage); ?>">
                Couriers
            </a>
            <a href="<?= BASE_URL ?>/manifests.php" class="nav-subitem <?= isActivePage(['manifests.php'], $currentPage); ?>">
                Manifests
            </a>
            <a href="<?= BASE_URL ?>/pickup-requests.php" class="nav-subitem <?= isActivePage(['pickup-requests.php'], $currentPage); ?>">
                Pickup Requests
            </a>
            <a href="<?= BASE_URL ?>/return.php" class="nav-subitem <?= isActivePage(['return.php'], $currentPage); ?>">
                Delivery Returns
            </a>
        </div>
    </div>

    <!-- Products -->
    <div class="nav-group <?= isMenuOpen($productPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($productPages, $currentPage); ?>">
            <i class="fa-solid fa-store"></i>
            <span>Products</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/product.php" class="nav-subitem <?= isActivePage(['product.php', 'product-list.php'], $currentPage); ?>">
                Product List
            </a>
            <a href="<?= BASE_URL ?>/product-add.php" class="nav-subitem <?= isActivePage(['product-add.php'], $currentPage); ?>">
                Add Product
            </a>
            <a href="<?= BASE_URL ?>/categories.php" class="nav-subitem <?= isActivePage(['categories.php'], $currentPage); ?>">
                Categories
            </a>
            <a href="<?= BASE_URL ?>/brands.php" class="nav-subitem <?= isActivePage(['brands.php'], $currentPage); ?>">
                Brands
            </a>
            <a href="<?= BASE_URL ?>/inventory.php" class="nav-subitem <?= isActivePage(['inventory.php'], $currentPage); ?>">
                Inventory
            </a>
            <a href="<?= BASE_URL ?>/stock-adjustments.php" class="nav-subitem <?= isActivePage(['stock-adjustments.php'], $currentPage); ?>">
                Stock Adjustments
            </a>
        </div>
    </div>

    <!-- Warehouse -->
    <div class="nav-group <?= isMenuOpen($warehousePages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($warehousePages, $currentPage); ?>">
            <i class="fa-solid fa-warehouse"></i>
            <span>Warehouse</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/warehouse.php" class="nav-subitem <?= isActivePage(['warehouse.php', 'warehouse.php'], $currentPage); ?>">
                Warehouses
            </a>
            <a href="<?= BASE_URL ?>/locations.php" class="nav-subitem <?= isActivePage(['locations.php'], $currentPage); ?>">
                Locations
            </a>
            <a href="<?= BASE_URL ?>/pick-lists.php" class="nav-subitem <?= isActivePage(['pick-lists.php'], $currentPage); ?>">
                Pick Lists
            </a>
            <a href="<?= BASE_URL ?>/packinglists.php" class="nav-subitem <?= isActivePage(['packinglists.php'], $currentPage); ?>">
                Packing Lists
            </a>
            <a href="<?= BASE_URL ?>/fulfillment.php" class="nav-subitem <?= isActivePage(['fulfillment.php'], $currentPage); ?>">
                Fulfillment
            </a>
        </div>
    </div>

    <!-- Integrations -->
    <div class="nav-group <?= isMenuOpen($integrationPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($integrationPages, $currentPage); ?>">
            <i class="fa-solid fa-plug"></i>
            <span>Integrations</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/integrations.php" class="nav-subitem <?= isActivePage(['integrations.php'], $currentPage); ?>">
                All Integrations
            </a>
            <a href="<?= BASE_URL ?>/woocommerce.php" class="nav-subitem <?= isActivePage(['woocommerce.php'], $currentPage); ?>">
                WooCommerce
            </a>
            <a href="<?= BASE_URL ?>/shopify.php" class="nav-subitem <?= isActivePage(['shopify.php'], $currentPage); ?>">
                Shopify
            </a>
            <a href="<?= BASE_URL ?>/daraz.php" class="nav-subitem <?= isActivePage(['daraz.php'], $currentPage); ?>">
                Daraz
            </a>
            <a href="<?= BASE_URL ?>/webhooks.php" class="nav-subitem <?= isActivePage(['webhooks.php'], $currentPage); ?>">
                Webhooks
            </a>
            <a href="<?= BASE_URL ?>/sync-jobs.php" class="nav-subitem <?= isActivePage(['sync-jobs.php'], $currentPage); ?>">
                Sync Jobs
            </a>
            <a href="<?= BASE_URL ?>/api-logs.php" class="nav-subitem <?= isActivePage(['api-logs.php'], $currentPage); ?>">
                API Logs
            </a>
        </div>
    </div>

    <p class="nav-section-label">REPORTS</p>

    <!-- Reports -->
    <div class="nav-group <?= isMenuOpen($reportPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($reportPages, $currentPage); ?>">
            <i class="fa-solid fa-chart-line"></i>
            <span>Reports</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/analytics.php" class="nav-subitem <?= isActivePage(['analytics.php'], $currentPage); ?>">
                Analytics
            </a>
            <a href="<?= BASE_URL ?>/financials.php" class="nav-subitem <?= isActivePage(['financials.php'], $currentPage); ?>">
                Financials
            </a>
            <a href="<?= BASE_URL ?>/sales-report.php" class="nav-subitem <?= isActivePage(['sales-report.php'], $currentPage); ?>">
                Sales Report
            </a>
            <a href="<?= BASE_URL ?>/inventory-report.php" class="nav-subitem <?= isActivePage(['inventory-report.php'], $currentPage); ?>">
                Inventory Report
            </a>
            <a href="<?= BASE_URL ?>/shipping-report.php" class="nav-subitem <?= isActivePage(['shipping-report.php'], $currentPage); ?>">
                Shipping Report
            </a>
            <a href="<?= BASE_URL ?>/risk-alerts.php" class="nav-subitem <?= isActivePage(['risk-alerts.php'], $currentPage); ?>">
                Risk Alerts
            </a>
        </div>
    </div>

    <p class="nav-section-label">SETTINGS</p>

    <!-- Settings -->
    <div class="nav-group <?= isMenuOpen($settingsPages, $currentPage); ?>">
        <button type="button" class="nav-item nav-toggle <?= isActivePage($settingsPages, $currentPage); ?>">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
            <i class="fa-solid fa-chevron-down nav-caret"></i>
        </button>

        <div class="nav-submenu">
            <a href="<?= BASE_URL ?>/settings.php" class="nav-subitem <?= isActivePage(['settings.php'], $currentPage); ?>">
                General Settings
            </a>
            <a href="<?= BASE_URL ?>/company-profile.php" class="nav-subitem <?= isActivePage(['company-profile.php'], $currentPage); ?>">
                Company Profile
            </a>
            <a href="<?= BASE_URL ?>/users.php" class="nav-subitem <?= isActivePage(['users.php'], $currentPage); ?>">
                Users
            </a>
            <a href="<?= BASE_URL ?>/roles.php" class="nav-subitem <?= isActivePage(['roles.php'], $currentPage); ?>">
                Roles & Access
            </a>
            <a href="<?= BASE_URL ?>/permissions.php" class="nav-subitem <?= isActivePage(['permissions.php'], $currentPage); ?>">
                Permissions
            </a>
            <a href="<?= BASE_URL ?>/billing.php" class="nav-subitem <?= isActivePage(['billing.php'], $currentPage); ?>">
                Billing
            </a>
            <a href="<?= BASE_URL ?>/system-preferences.php" class="nav-subitem <?= isActivePage(['system-preferences.php'], $currentPage); ?>">
                System Preferences
            </a>
        </div>
    </div>

    <a href="<?= BASE_URL ?>/logout.php" class="nav-item nav-item-logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>
</nav>

<div class="sidebar-footer">
    <div class="sf-avatar"><?= htmlspecialchars($initials) ?></div>

    <div class="sf-info">
        <p class="sf-name"><?= htmlspecialchars($fullName) ?></p>
        <p class="sf-role"><?= htmlspecialchars(ucfirst($role)) ?></p>
    </div>

    <a href="<?= BASE_URL ?>/settings.php" class="sf-more" title="Account Settings">
        <i class="fa-solid fa-ellipsis-vertical"></i>
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggles = document.querySelectorAll('.nav-toggle');

    toggles.forEach(toggle => {
        toggle.addEventListener('click', function () {
            const group = this.closest('.nav-group');
            if (group) {
                group.classList.toggle('open');
            }
        });
    });
});
</script>