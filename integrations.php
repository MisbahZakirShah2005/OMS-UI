<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$flash = get_flash();

$pageTitle = 'Integrations';
$breadcrumbPage = 'Integrations';
$dateRangeText = 'Last 30 Days';
$notificationCount = 2;

$companyId = (int)($_SESSION['company_id'] ?? 0);

if ($companyId <= 0) {
    set_flash('error', 'Company session not found.');
    redirect(BASE_URL . '/dashboard.php');
}

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/
$filter = clean_input($_GET['filter'] ?? 'all');
$search = trim($_GET['search'] ?? '');

$allowedFilters = ['all', 'active', 'inactive', 'error'];
if (!in_array($filter, $allowedFilters, true)) {
    $filter = 'all';
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/
$statsStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_integrations,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_integrations,
        SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_integrations,
        SUM(CASE WHEN status = 'error' THEN 1 ELSE 0 END) AS error_integrations
    FROM integrations
    WHERE company_id = :company_id
");
$statsStmt->execute([
    ':company_id' => $companyId
]);
$stats = $statsStmt->fetch(PDO::FETCH_ASSOC) ?: [
    'total_integrations' => 0,
    'active_integrations' => 0,
    'inactive_integrations' => 0,
    'error_integrations' => 0,
];

/*
|--------------------------------------------------------------------------
| JOB STATS
|--------------------------------------------------------------------------
*/
$jobStatsStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_jobs,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_jobs,
        SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) AS failed_jobs,
        SUM(CASE WHEN status = 'queued' THEN 1 ELSE 0 END) AS queued_jobs,
        SUM(CASE WHEN status IN ('running','processing','retrying') THEN 1 ELSE 0 END) AS processing_jobs
    FROM sync_jobs
    WHERE company_id = :company_id
");
$jobStatsStmt->execute([
    ':company_id' => $companyId
]);
$jobStats = $jobStatsStmt->fetch(PDO::FETCH_ASSOC) ?: [
    'total_jobs' => 0,
    'completed_jobs' => 0,
    'failed_jobs' => 0,
    'queued_jobs' => 0,
    'processing_jobs' => 0,
];

/*
|--------------------------------------------------------------------------
| INCIDENTS
|--------------------------------------------------------------------------
*/
$incidentStmt = $pdo->prepare("
    SELECT
        far.id,
        far.endpoint,
        far.http_status_code,
        far.error_message,
        far.created_at,
        i.integration_name
    FROM failed_api_requests far
    INNER JOIN integrations i ON i.id = far.integration_id
    WHERE far.company_id = :company_id
    ORDER BY far.id DESC
    LIMIT 3
");
$incidentStmt->execute([
    ':company_id' => $companyId
]);
$incidents = $incidentStmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| LIST QUERY
|--------------------------------------------------------------------------
*/
$whereSql = " WHERE i.company_id = :company_id ";
$params = [
    ':company_id' => $companyId
];

if ($filter !== 'all') {
    $whereSql .= " AND i.status = :status_filter ";
    $params[':status_filter'] = $filter;
}

if ($search !== '') {
    $whereSql .= " AND (
        i.integration_name LIKE :search
        OR i.integration_type LIKE :search
        OR i.store_name LIKE :search
        OR i.store_url LIKE :search
        OR i.external_store_id LIKE :search
    ) ";
    $params[':search'] = '%' . $search . '%';
}

$listSql = "
    SELECT
        i.*,
        (
            SELECT COUNT(*)
            FROM integration_credentials ic
            WHERE ic.integration_id = i.id
        ) AS total_credentials,
        (
            SELECT COUNT(*)
            FROM sync_jobs sj
            WHERE sj.integration_id = i.id
        ) AS total_sync_jobs,
        (
            SELECT COUNT(*)
            FROM sync_jobs sj
            WHERE sj.integration_id = i.id
              AND sj.status = 'failed'
        ) AS failed_sync_jobs,
        (
            SELECT MAX(sj.finished_at)
            FROM sync_jobs sj
            WHERE sj.integration_id = i.id
        ) AS last_job_finished_at
    FROM integrations i
    {$whereSql}
    ORDER BY i.id DESC
";

$listStmt = $pdo->prepare($listSql);
$listStmt->execute($params);
$integrations = $listStmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| TYPES MAP
|--------------------------------------------------------------------------
*/
$integrationTypes = [
    'shopify' => 'Shopify',
    'woocommerce' => 'WooCommerce',
    'daraz' => 'Daraz',
    'courier_leopard' => 'Leopard Courier',
    'courier_trax' => 'Trax Courier',
    'courier_tcs' => 'TCS Courier',
    'courier_blueex' => 'BlueEx Courier',
    'custom' => 'Custom Integration',
];

function integrationIcon(string $type): string
{
    return match ($type) {
        'shopify' => '🛍️',
        'woocommerce' => '🛒',
        'daraz' => '🏪',
        'courier_leopard', 'courier_trax', 'courier_tcs', 'courier_blueex' => '🚚',
        default => '🔌',
    };
}

function integrationStatusClass(string $status): string
{
    return match ($status) {
        'active' => 'active',
        'error' => 'error',
        default => 'inactive',
    };
}

$totalIntegrations = (int)($stats['total_integrations'] ?? 0);
$activeIntegrations = (int)($stats['active_integrations'] ?? 0);
$inactiveIntegrations = (int)($stats['inactive_integrations'] ?? 0);
$errorIntegrations = (int)($stats['error_integrations'] ?? 0);
$activePercent = $totalIntegrations > 0 ? round(($activeIntegrations / $totalIntegrations) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'partials/head.php'; ?>
    <title>Integrations - <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/integrations.css">
    <style>
        .dropdown-menu {
            position: absolute;
            right: 0;
            top: 38px;
            min-width: 180px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.12);
            z-index: 50;
            display: none;
            padding: 8px;
        }
        .dropdown-wrap { position: relative; }
        .dropdown-menu.open { display: block; }
        .dropdown-item-btn, .dropdown-item-link {
            width: 100%;
            display: block;
            text-align: left;
            background: transparent;
            border: 0;
            padding: 10px 12px;
            border-radius: 10px;
            color: #0f172a;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        .dropdown-item-btn:hover, .dropdown-item-link:hover {
            background: #f8fafc;
        }
        .dropdown-item-btn.danger {
            color: #dc2626;
        }
        .hidden { display:none !important; }
        .modal-box.lg { max-width: 760px; width: calc(100% - 32px); }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 14px;
        }
        .form-group { display:flex; flex-direction:column; gap:8px; margin-bottom:14px; }
        .form-group.full { grid-column: 1 / -1; }
        .form-group label { font-weight:600; color:#0f172a; font-size:14px; }
        .form-group input, .form-group select {
            height: 44px;
            border: 1px solid #dbe2ea;
            border-radius: 12px;
            padding: 0 14px;
            width: 100%;
        }
        .form-hint { font-size:12px; color:#64748b; }
        .modal-footer-actions {
            display:flex;
            justify-content:flex-end;
            gap:12px;
            margin-top:18px;
        }
        .btn-danger {
            background:#dc2626;
            color:#fff;
            border:0;
            border-radius:12px;
            padding:10px 16px;
            cursor:pointer;
        }
    </style>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <?php include 'partials/sidebar.php'; ?>
</aside>

<div class="main-wrapper" id="mainWrapper">

    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>

    <main class="page-content integrations-page" aria-label="Main content">

        <?php if ($flash): ?>
            <div class="integration-alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <div class="page-header-left">
                <h1 class="page-main-title">Integrations</h1>
                <p class="page-subtitle">
                    Connect Shopify, WooCommerce, Daraz, and courier platforms to sync customers, products, orders, and shipment activity into your OMS.
                </p>
            </div>

            <div class="page-header-actions">
                <a href="<?= BASE_URL ?>/sync-logs.php" class="btn-secondary">Logs</a>
                <button class="btn-primary" id="btn-new-integration" type="button">New Integration</button>
            </div>
        </div>

        <div class="stats-grid" aria-label="Integration statistics">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon-box blue">🔌</div>
                    <span class="stat-badge badge-green"><?= $totalIntegrations > 0 ? 'Live' : '0' ?></span>
                </div>
                <div class="stat-value"><?= number_format($totalIntegrations) ?></div>
                <div class="stat-label">Total Integrations</div>
                <div class="stat-helper"><strong><?= number_format($totalIntegrations) ?></strong> connected channels and courier accounts</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon-box green">✅</div>
                    <span class="stat-badge badge-green"><?= $activePercent ?>%</span>
                </div>
                <div class="stat-value"><?= number_format($activeIntegrations) ?></div>
                <div class="stat-label">Active Integrations</div>
                <div class="stat-helper"><strong><?= $activePercent ?>%</strong> of all integrations are currently active</div>
            </div>

            <div class="stat-card blue-card">
                <div class="stat-top">
                    <div class="stat-icon-box white">⏳</div>
                    <span class="stat-badge badge-white"><?= number_format((int)$jobStats['queued_jobs']) ?> queued</span>
                </div>
                <div class="stat-value"><?= number_format((int)$jobStats['total_jobs']) ?></div>
                <div class="stat-label">Sync Jobs</div>
                <div class="stat-helper"><strong><?= number_format((int)$jobStats['completed_jobs']) ?></strong> completed sync jobs recorded</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon-box red">⚠️</div>
                    <span class="stat-badge badge-red"><?= number_format($errorIntegrations) ?></span>
                </div>
                <div class="stat-value"><?= number_format((int)$jobStats['failed_jobs']) ?></div>
                <div class="stat-label">Failed Sync Jobs</div>
                <div class="stat-helper"><strong><?= number_format($errorIntegrations) ?></strong> integrations currently in error state</div>
            </div>

        </div>

        <div class="bottom-grid">

            <div class="table-card" aria-label="Integrations list">

                <div class="table-card-header">
                    <div class="table-card-title">Integration Connections</div>
                    <div class="table-card-subtitle">Manage and monitor all store and courier integrations</div>
                </div>

                <div class="table-toolbar">
                    <div class="filter-tabs" role="tablist" aria-label="Integration status filter">
                        <a href="<?= BASE_URL ?>/integrations.php?filter=all&search=<?= urlencode($search) ?>" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>">All</a>
                        <a href="<?= BASE_URL ?>/integrations.php?filter=active&search=<?= urlencode($search) ?>" class="filter-tab <?= $filter === 'active' ? 'active' : '' ?>">Active</a>
                        <a href="<?= BASE_URL ?>/integrations.php?filter=inactive&search=<?= urlencode($search) ?>" class="filter-tab <?= $filter === 'inactive' ? 'active' : '' ?>">Inactive</a>
                        <a href="<?= BASE_URL ?>/integrations.php?filter=error&search=<?= urlencode($search) ?>" class="filter-tab <?= $filter === 'error' ? 'active' : '' ?>">
                            Errors
                            <span class="nav-badge" style="background:#ef4444;margin-left:4px;"><?= number_format($errorIntegrations) ?></span>
                        </a>
                    </div>

                    <form method="GET" action="<?= BASE_URL ?>/integrations.php" class="table-search-row">
                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                        <div class="table-search">
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search integrations..." aria-label="Search integrations" />
                        </div>
                        <button class="btn-secondary" type="submit" style="height:36px;padding:0 12px;border-radius:12px;">Search</button>
                    </form>
                </div>

                <div class="rules-table-wrap" role="region" aria-label="Integrations table" tabindex="0">
                    <table aria-label="Integrations list">
                        <thead>
                            <tr>
                                <th style="width:40px;"><input type="checkbox" aria-label="Select all" /></th>
                                <th>Integration</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Credentials</th>
                                <th>Last Sync</th>
                                <th>Actions</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($integrations)): ?>
                                <tr>
                                    <td colspan="8" style="padding:24px 22px; text-align:center; color:#64748b;">
                                        No integrations found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($integrations as $integration): ?>
                                    <?php
                                    $typeLabel = $integrationTypes[$integration['integration_type']] ?? $integration['integration_type'];
                                    $statusClass = integrationStatusClass((string)$integration['status']);
                                    $lastSyncText = $integration['last_sync_at']
                                        ? date('M d, Y H:i', strtotime($integration['last_sync_at']))
                                        : 'Never';
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="cb-wrap">
                                                <input type="checkbox" aria-label="Select integration <?= (int)$integration['id'] ?>" />
                                            </div>
                                        </td>

                                        <td>
                                            <div class="rule-name-cell">
                                                <div class="rule-icon"><?= integrationIcon((string)$integration['integration_type']) ?></div>
                                                <div>
                                                    <div class="rule-name"><?= htmlspecialchars($integration['integration_name']) ?></div>
                                                    <div class="rule-desc">
                                                        <?= htmlspecialchars($integration['store_name'] ?: ($integration['store_url'] ?: 'No store label')) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="status-badge <?= $statusClass ?>">
                                                <span class="dot"></span>
                                                <?= htmlspecialchars(ucfirst($integration['status'])) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="trigger-pill"><?= htmlspecialchars($typeLabel) ?></span>
                                        </td>

                                        <td>
                                            <div class="action-pills">
                                                <span class="action-pill"><?= (int)$integration['total_credentials'] ?> keys</span>
                                                <span class="action-pill"><?= htmlspecialchars($integration['auth_type']) ?></span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="last-run-text"><?= htmlspecialchars($lastSyncText) ?></span>
                                        </td>

                                        <td>
                                            <div class="action-pills">
                                                <form method="POST" action="<?= BASE_URL ?>/modules/integrations/queue-sync.php" style="display:inline;">
                                                    <input type="hidden" name="integration_id" value="<?= (int)$integration['id'] ?>">
                                                    <input type="hidden" name="job_type" value="initial_import">
                                                    <button type="submit" class="action-pill" style="cursor:pointer;">Run Sync</button>
                                                </form>

                                                <form method="POST" action="<?= BASE_URL ?>/modules/integrations/toggle-status.php" style="display:inline;">
                                                    <input type="hidden" name="integration_id" value="<?= (int)$integration['id'] ?>">
                                                    <button type="submit" class="action-pill" style="cursor:pointer;">
                                                        <?= $integration['status'] === 'active' ? 'Disable' : 'Enable' ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="dropdown-wrap">
                                                <button class="menu-btn row-menu-toggle" type="button" aria-label="Row options">⋮</button>
                                                <div class="dropdown-menu">
                                                    <button
                                                        type="button"
                                                        class="dropdown-item-btn edit-integration-btn"
                                                        data-id="<?= (int)$integration['id'] ?>"
                                                        data-type="<?= htmlspecialchars($integration['integration_type']) ?>"
                                                        data-name="<?= htmlspecialchars($integration['integration_name']) ?>"
                                                        data-store_name="<?= htmlspecialchars((string)$integration['store_name']) ?>"
                                                        data-store_url="<?= htmlspecialchars((string)$integration['store_url']) ?>"
                                                        data-external_store_id="<?= htmlspecialchars((string)$integration['external_store_id']) ?>"
                                                        data-auth_type="<?= htmlspecialchars((string)$integration['auth_type']) ?>"
                                                    >
                                                        Edit
                                                    </button>

                                                    <form method="POST" action="<?= BASE_URL ?>/modules/integrations/delete.php" onsubmit="return confirm('Are you sure you want to delete this integration?');">
                                                        <input type="hidden" name="integration_id" value="<?= (int)$integration['id'] ?>">
                                                        <button type="submit" class="dropdown-item-btn danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span class="table-footer-info">Showing <?= count($integrations) ?> integration(s)</span>
                    <div class="pagination" aria-label="Pagination">
                        <button class="page-btn active">1</button>
                    </div>
                </div>

            </div>

            <div class="activity-card" aria-label="Integration activity">
                <div class="activity-card-header">
                    <div class="activity-card-title">Integration Activity</div>
                    <div class="activity-card-subtitle">Master sync overview</div>
                </div>

                <div class="donut-wrap">
                    <div class="donut-container" aria-label="Activity donut chart">
                        <div class="donut-center">
                            <div class="donut-pct"><?= $activePercent ?>%</div>
                            <div class="donut-label">Active</div>
                        </div>
                    </div>

                    <div class="donut-legend">
                        <div class="legend-item">
                            <div class="legend-dot" style="background:#2563eb;"></div>
                            <div class="legend-info">
                                <div class="legend-count"><?= number_format($activeIntegrations) ?></div>
                                <div class="legend-name">Active</div>
                            </div>
                        </div>

                        <div class="legend-item">
                            <div class="legend-dot" style="background:#e2e8f0;border:1px solid #cbd5e1;"></div>
                            <div class="legend-info">
                                <div class="legend-count"><?= number_format($inactiveIntegrations) ?></div>
                                <div class="legend-name">Inactive</div>
                            </div>
                        </div>

                        <div class="legend-item">
                            <div class="legend-dot" style="background:#ef4444;"></div>
                            <div class="legend-info">
                                <div class="legend-count"><?= number_format($errorIntegrations) ?></div>
                                <div class="legend-name">Errors</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="incident-section">
                    <div class="incident-section-title">
                        Incident Log
                        <a href="<?= BASE_URL ?>/sync-logs.php" class="view-all-link">View All</a>
                    </div>

                    <?php if (empty($incidents)): ?>
                        <div class="incident-item">
                            <div class="incident-body">
                                <div class="incident-title">No recent incidents</div>
                                <div class="incident-desc">Your recent integration activity looks clean.</div>
                                <div class="incident-time">System status normal</div>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($incidents as $incident): ?>
                            <div class="incident-item">
                                <div class="incident-body">
                                    <div class="incident-title"><?= htmlspecialchars($incident['integration_name']) ?></div>
                                    <div class="incident-desc">
                                        <?= htmlspecialchars(($incident['http_status_code'] ? 'HTTP ' . $incident['http_status_code'] . ' - ' : '') . ($incident['error_message'] ?: $incident['endpoint'])) ?>
                                    </div>
                                    <div class="incident-time">
                                        <?= htmlspecialchars(date('M d, Y · H:i', strtotime($incident['created_at']))) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </main>

    <footer class="dashboard-footer">
        <span>© 2026 OMS Platform</span>
        <span><?= htmlspecialchars($_SESSION['company_name'] ?? 'Company') ?></span>
    </footer>

</div>

<!-- CONNECT / CREATE MODAL -->
<div class="modal-overlay" id="modal-connect" role="dialog" aria-modal="true" aria-label="Connect your store">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title-area">
                <div class="modal-title">Connect Your Store</div>
                <div class="modal-subtitle">
                    Integrate your e-commerce store or courier service to automate order sync, customer import, and shipment flows.
                </div>
            </div>
            <button class="modal-close" id="btn-close-modal-connect" aria-label="Close modal" type="button">×</button>
        </div>

        <div class="modal-body">
            <div class="connect-cards-grid">
                <div class="connect-card" onclick="openFormModal('woocommerce')" tabindex="0" role="button">
                    <div class="connect-card-icon cc-woo">🛒</div>
                    <div class="connect-card-name">WooCommerce</div>
                    <div class="connect-card-desc">Connect your WooCommerce store.</div>
                    <button class="connect-btn" type="button">Connect</button>
                </div>

                <div class="connect-card" onclick="openFormModal('shopify')" tabindex="0" role="button">
                    <div class="connect-card-icon cc-shopify">🛍️</div>
                    <div class="connect-card-name">Shopify</div>
                    <div class="connect-card-desc">Connect your Shopify store.</div>
                    <button class="connect-btn" type="button">Connect</button>
                </div>

                <div class="connect-card" onclick="openFormModal('daraz')" tabindex="0" role="button">
                    <div class="connect-card-icon cc-daraz">🏪</div>
                    <div class="connect-card-name">Daraz</div>
                    <div class="connect-card-desc">Connect your Daraz seller account.</div>
                    <button class="connect-btn" type="button">Connect</button>
                </div>

                <div class="connect-card" onclick="openFormModal('custom')" tabindex="0" role="button">
                    <div class="connect-card-icon cc-courier">🚚</div>
                    <div class="connect-card-name">Courier / Custom</div>
                    <div class="connect-card-desc">Connect courier or custom integration.</div>
                    <button class="connect-btn" type="button">Connect</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM MODAL -->
<div class="modal-overlay" id="modal-form" role="dialog" aria-modal="true" aria-label="Integration form">
    <div class="modal-box lg" id="modal-form-box"></div>
</div>

<script>
function openModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.remove('open');
    const anyOpen = document.querySelector('.modal-overlay.open');
    if (!anyOpen) document.body.style.overflow = '';
}

document.getElementById('btn-new-integration')?.addEventListener('click', function () {
    openModal('modal-connect');
});

document.getElementById('btn-close-modal-connect')?.addEventListener('click', function () {
    closeModal('modal-connect');
});

document.getElementById('modal-connect')?.addEventListener('click', function (e) {
    if (e.target === this) closeModal('modal-connect');
});

document.getElementById('modal-form')?.addEventListener('click', function (e) {
    if (e.target === this) closeModal('modal-form');
});

document.querySelectorAll('.row-menu-toggle').forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            if (menu !== this.nextElementSibling) menu.classList.remove('open');
        });
        this.nextElementSibling?.classList.toggle('open');
    });
});

document.addEventListener('click', function () {
    document.querySelectorAll('.dropdown-menu').forEach(menu => menu.classList.remove('open'));
});

const platformConfigs = {
    shopify: {
        name: 'Shopify',
        type: 'shopify',
        fields: [
            { name: 'integration_name', label: 'Integration Name', placeholder: 'Shopify Main Store' },
            { name: 'store_name', label: 'Store Name', placeholder: 'My Shopify Store' },
            { name: 'store_url', label: 'Store URL', placeholder: 'https://yourstore.myshopify.com' },
            { name: 'credential_access_token', label: 'Access Token', placeholder: 'shpat_xxxxx' },
            { name: 'credential_webhook_secret', label: 'Webhook Secret', placeholder: 'Webhook secret' }
        ]
    },
    woocommerce: {
        name: 'WooCommerce',
        type: 'woocommerce',
        fields: [
            { name: 'integration_name', label: 'Integration Name', placeholder: 'WooCommerce Store' },
            { name: 'store_name', label: 'Store Name', placeholder: 'My Woo Store' },
            { name: 'store_url', label: 'Store URL', placeholder: 'https://yourstore.com' },
            { name: 'credential_api_key', label: 'Consumer Key', placeholder: 'ck_xxxxx' },
            { name: 'credential_api_secret', label: 'Consumer Secret', placeholder: 'cs_xxxxx' },
            { name: 'credential_webhook_secret', label: 'Webhook Secret', placeholder: 'Webhook secret' }
        ]
    },
    daraz: {
        name: 'Daraz',
        type: 'daraz',
        fields: [
            { name: 'integration_name', label: 'Integration Name', placeholder: 'Daraz Store' },
            { name: 'store_name', label: 'Store Name', placeholder: 'My Daraz Seller' },
            { name: 'external_store_id', label: 'Seller ID', placeholder: 'Seller ID' },
            { name: 'credential_api_key', label: 'API Key', placeholder: 'API Key' },
            { name: 'credential_api_secret', label: 'API Secret', placeholder: 'API Secret' }
        ]
    },
    custom: {
        name: 'Custom Integration',
        type: 'custom',
        fields: [
            { name: 'integration_name', label: 'Integration Name', placeholder: 'Custom Integration' },
            { name: 'store_name', label: 'Account Name', placeholder: 'Main Account' },
            { name: 'store_url', label: 'Base URL', placeholder: 'https://api.example.com' },
            { name: 'credential_api_key', label: 'API Key', placeholder: 'API Key' },
            { name: 'credential_api_secret', label: 'API Secret', placeholder: 'API Secret' },
            { name: 'credential_access_token', label: 'Access Token', placeholder: 'Access Token' }
        ]
    }
};

function renderField(field, values = {}) {
    const value = values[field.name] ?? '';
    return `
        <div class="form-group ${field.full ? 'full' : ''}">
            <label>${field.label}</label>
            <input type="text" name="${field.name}" value="${escapeHtml(value)}" placeholder="${field.placeholder || ''}">
        </div>
    `;
}

function buildCreateFormHTML(platform) {
    const cfg = platformConfigs[platform];
    if (!cfg) return '<div class="modal-body">Invalid platform</div>';

    return `
        <div class="modal-header">
            <div class="modal-title-area">
                <div class="modal-title">Connect ${cfg.name}</div>
                <div class="modal-subtitle">Create a new ${cfg.name} integration.</div>
            </div>
            <button class="modal-close" type="button" onclick="closeModal('modal-form')">×</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="<?= BASE_URL ?>/modules/integrations/create.php">
                <input type="hidden" name="integration_type" value="${cfg.type}">
                <input type="hidden" name="auth_type" value="api_key">

                <div class="form-grid">
                    ${cfg.fields.map(f => renderField(f)).join('')}
                </div>

                <div class="modal-footer-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('modal-form')">Cancel</button>
                    <button type="submit" class="btn-primary">Save Integration</button>
                </div>
            </form>
        </div>
    `;
}

function buildEditFormHTML(values) {
    const cfg = platformConfigs[values.integration_type] || platformConfigs.custom;

    return `
        <div class="modal-header">
            <div class="modal-title-area">
                <div class="modal-title">Edit ${cfg.name}</div>
                <div class="modal-subtitle">Update integration details.</div>
            </div>
            <button class="modal-close" type="button" onclick="closeModal('modal-form')">×</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="<?= BASE_URL ?>/modules/integrations/update.php">
                <input type="hidden" name="integration_id" value="${escapeHtml(values.id || '')}">
                <input type="hidden" name="integration_type" value="${escapeHtml(values.integration_type || cfg.type)}">
                <input type="hidden" name="auth_type" value="${escapeHtml(values.auth_type || 'api_key')}">

                <div class="form-grid">
                    ${renderField({name:'integration_name', label:'Integration Name', placeholder:'Integration Name'}, values)}
                    ${renderField({name:'store_name', label:'Store Name', placeholder:'Store Name'}, values)}
                    ${renderField({name:'store_url', label:'Store URL', placeholder:'https://example.com'}, values)}
                    ${renderField({name:'external_store_id', label:'External Store ID', placeholder:'Optional'}, values)}
                </div>

                <div class="modal-footer-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal('modal-form')">Cancel</button>
                    <button type="submit" class="btn-primary">Update Integration</button>
                </div>
            </form>
        </div>
    `;
}

function openFormModal(platform) {
    const box = document.getElementById('modal-form-box');
    box.innerHTML = buildCreateFormHTML(platform);
    closeModal('modal-connect');
    openModal('modal-form');
}

document.querySelectorAll('.edit-integration-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const values = {
            id: this.dataset.id || '',
            integration_type: this.dataset.type || '',
            integration_name: this.dataset.name || '',
            store_name: this.dataset.store_name || '',
            store_url: this.dataset.store_url || '',
            external_store_id: this.dataset.external_store_id || '',
            auth_type: this.dataset.auth_type || 'api_key'
        };

        const box = document.getElementById('modal-form-box');
        box.innerHTML = buildEditFormHTML(values);
        openModal('modal-form');
    });
});

function escapeHtml(value) {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}
</script>
</body>
</html>