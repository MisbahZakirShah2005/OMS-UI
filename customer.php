<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/tenant-database.php';

$tenantDbName = $_SESSION['tenant_db'] ?? '';

if ($tenantDbName === '') {
    set_flash('error', 'Tenant database not found in session.');
    redirect(BASE_URL . '/index.php');
}

$tenantPdo = getTenantConnection($tenantDbName);
$flash = get_flash();

$pageTitle = 'Customers';
$breadcrumbPage = 'Customers';
$dateRangeText = 'Last 30 Days';
$notificationCount = 3;

$search = trim($_GET['search'] ?? '');
$filter = trim($_GET['filter'] ?? 'all');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

/*
|--------------------------------------------------------------------------
| CUSTOMER GROUPS
|--------------------------------------------------------------------------
*/
$customerGroups = [];
$groupTableExists = false;

try {
    $checkTableStmt = $tenantPdo->query("SHOW TABLES LIKE 'customer_groups'");
    $groupTableExists = $checkTableStmt->rowCount() > 0;

    if ($groupTableExists) {
        $groupsStmt = $tenantPdo->query("
            SELECT id, name
            FROM customer_groups
            WHERE status = 'active'
            ORDER BY name ASC
        ");
        $customerGroups = $groupsStmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    $groupTableExists = false;
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/
$statsSql = "
    SELECT
        COUNT(DISTINCT c.id) AS total_customers,
        SUM(CASE WHEN DATE(c.created_at) = CURDATE() THEN 1 ELSE 0 END) AS new_today
    FROM customers c
";
$stats = $tenantPdo->query($statsSql)->fetch(PDO::FETCH_ASSOC);

// $segmentStatsSql = "
//     SELECT
//         c.id,
//         COUNT(o.id) AS total_orders,
//         COALESCE(SUM(o.total_amount), 0) AS total_spent,
//         SUM(CASE WHEN o.order_status = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders,
//         SUM(CASE WHEN o.order_status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_orders,
//         SUM(CASE WHEN o.order_status = 'returned' THEN 1 ELSE 0 END) AS returned_orders
//     FROM customers c
//     LEFT JOIN orders o ON o.customer_id = c.id
//     GROUP BY c.id
// ";
// $segmentRows = $tenantPdo->query($segmentStatsSql)->fetchAll(PDO::FETCH_ASSOC);

// $returningCount = 0;
// $vipCount = 0;
// $riskyCount = 0;
// $blacklistedCount = 0;

// foreach ($segmentRows as $row) {
//     $totalOrders = (int)$row['total_orders'];
//     $totalSpent = (float)$row['total_spent'];
//     $cancelled = (int)$row['cancelled_orders'];
//     $returned = (int)$row['returned_orders'];

//     $riskScore = min(100, ($cancelled * 18) + ($returned * 22));

//     if ($totalOrders >= 2) {
//         $returningCount++;
//     }

//     if ($totalSpent >= 10000 || $totalOrders >= 40) {
//         $vipCount++;
//     }

//     if ($riskScore >= 60) {
//         $riskyCount++;
//     }
// }


$returningCount = 0;
$vipCount = 0;
$riskyCount = 0;
$blacklistedCount = 0;

/*
|--------------------------------------------------------------------------
| GROUP-BASED STATS
|--------------------------------------------------------------------------
*/
if ($groupTableExists) {
    $groupStatsStmt = $tenantPdo->query("
        SELECT
            LOWER(cg.name) AS group_name,
            COUNT(DISTINCT cgm.customer_id) AS total_customers
        FROM customer_groups cg
        LEFT JOIN customer_group_members cgm ON cgm.group_id = cg.id
        WHERE cg.status = 'active'
        GROUP BY cg.id, cg.name
    ");

    $groupStats = $groupStatsStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($groupStats as $groupStat) {
        $groupName = trim((string)$groupStat['group_name']);
        $count = (int)$groupStat['total_customers'];

        if ($groupName === 'vip') {
            $vipCount = $count;
        }

        if ($groupName === 'returning') {
            $returningCount = $count;
        }

        if ($groupName === 'risky' || $groupName === 'high risk') {
            $riskyCount += $count;
        }

        if ($groupName === 'blacklisted' || $groupName === 'blacklist') {
            $blacklistedCount += $count;
        }
    }
}
/*
|--------------------------------------------------------------------------
| CUSTOMER QUERY
|--------------------------------------------------------------------------
*/
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(c.name LIKE :search OR c.email LIKE :search OR c.phone LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

$baseSql = "
    FROM customers c
    LEFT JOIN customer_addresses ca
        ON ca.customer_id = c.id AND ca.is_default = 1
    LEFT JOIN orders o
        ON o.customer_id = c.id
";

if (!empty($where)) {
    $baseSql .= " WHERE " . implode(" AND ", $where);
}

$countSql = "SELECT COUNT(DISTINCT c.id) " . $baseSql;
$countStmt = $tenantPdo->prepare($countSql);
$countStmt->execute($params);
$totalCustomers = (int)$countStmt->fetchColumn();

$listSql = "
    SELECT
        c.id,
        c.name,
        c.email,
        c.phone,
        c.created_at,
        ca.city,
        ca.country,
        ca.address_line_1,
        COUNT(DISTINCT o.id) AS total_orders,
        COALESCE(SUM(o.total_amount), 0) AS total_spent,
        SUM(CASE WHEN o.order_status = 'delivered' THEN 1 ELSE 0 END) AS delivered_orders,
        SUM(CASE WHEN o.order_status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_orders,
        SUM(CASE WHEN o.order_status = 'returned' THEN 1 ELSE 0 END) AS returned_orders
";

if ($groupTableExists) {
    $listSql .= ",
        GROUP_CONCAT(DISTINCT cg.name ORDER BY cg.name SEPARATOR ', ') AS assigned_groups,
        GROUP_CONCAT(DISTINCT cg.id ORDER BY cg.name SEPARATOR ',') AS assigned_group_ids
    ";
} else {
    $listSql .= ",
        '' AS assigned_groups,
        '' AS assigned_group_ids
    ";
}

$listSql .= "
    " . $baseSql . "
";

if ($groupTableExists) {
    $listSql .= "
        LEFT JOIN customer_group_members cgm ON cgm.customer_id = c.id
        LEFT JOIN customer_groups cg ON cg.id = cgm.group_id
    ";
}

$listSql .= "
    GROUP BY c.id, c.name, c.email, c.phone, c.created_at, ca.city, ca.country, ca.address_line_1
    ORDER BY c.id DESC
    LIMIT :limit OFFSET :offset
";

$listStmt = $tenantPdo->prepare($listSql);

foreach ($params as $key => $value) {
    $listStmt->bindValue($key, $value, PDO::PARAM_STR);
}
$listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();

$customers = $listStmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| FILTER / UI DATA
|--------------------------------------------------------------------------
*/
$filteredCustomers = [];

foreach ($customers as $customer) {
    $totalOrders = (int)$customer['total_orders'];
    $totalSpent = (float)$customer['total_spent'];
    $delivered = (int)$customer['delivered_orders'];
    $cancelled = (int)$customer['cancelled_orders'];
    $returned = (int)$customer['returned_orders'];

    $riskScore = min(100, ($cancelled * 18) + ($returned * 22));
    $deliveredRate = $totalOrders > 0 ? round(($delivered / $totalOrders) * 100) : 0;

    $assignedGroupNames = [];
    if (!empty($customer['assigned_groups'])) {
        $assignedGroupNames = array_map(
            fn($g) => strtolower(trim($g)),
            explode(',', $customer['assigned_groups'])
        );
    }

    // default derived segment fallback
    $segment = 'new';
    if ($totalSpent >= 10000 || $totalOrders >= 40) {
        $segment = 'vip';
    } elseif ($riskScore >= 60) {
        $segment = 'risky';
    } elseif ($totalOrders >= 2) {
        $segment = 'returning';
    }

    // manual groups override
    if (in_array('blacklisted', $assignedGroupNames, true) || in_array('blacklist', $assignedGroupNames, true)) {
        $segment = 'blacklisted';
    } elseif (in_array('vip', $assignedGroupNames, true)) {
        $segment = 'vip';
    } elseif (in_array('risky', $assignedGroupNames, true) || in_array('high risk', $assignedGroupNames, true)) {
        $segment = 'risky';
    } elseif (in_array('returning', $assignedGroupNames, true)) {
        $segment = 'returning';
    }

    $customer['risk_score'] = $riskScore;
    $customer['delivered_rate'] = $deliveredRate;
    $customer['segment'] = $segment;
    $customer['assigned_group_names'] = $assignedGroupNames;

    if ($filter === 'all' || $filter === $segment) {
        $filteredCustomers[] = $customer;
    }
}

$totalPages = max(1, (int)ceil($totalCustomers / $perPage));

function customerInitials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $initials = '';

    if (!empty($parts[0])) {
        $initials .= strtoupper(substr($parts[0], 0, 1));
    }
    if (count($parts) > 1 && !empty($parts[1])) {
        $initials .= strtoupper(substr($parts[1], 0, 1));
    }

    return $initials ?: 'CU';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'partials/head.php'; ?>
    <title>Customers - <?= htmlspecialchars(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/customer.css">
</head>
<body>

<aside class="sidebar" id="sidebar">
    <?php include 'partials/sidebar.php'; ?>
</aside>

<div class="main-wrapper" id="mainWrapper">

    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>

    <main class="page-content customer-page">

        <?php if ($flash): ?>
            <div class="customer-alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= $flash['message']; ?>
            </div>
        <?php endif; ?>

        <?php if (!$groupTableExists): ?>
            <div class="customer-alert error">
                Customer groups tables are not installed in this tenant DB yet.
            </div>
        <?php endif; ?>

        <section class="customer-stats-grid">
            <div class="customer-stat-card">
                <div class="customer-stat-icon green"><i class="fa-solid fa-users"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">Total Customers</p>
                    <h3 class="customer-stat-value"><?= number_format((int)($stats['total_customers'] ?? 0)) ?></h3>
                    <p class="customer-stat-sub">vs last month</p>
                </div>
            </div>

            <div class="customer-stat-card">
                <div class="customer-stat-icon blue"><i class="fa-solid fa-user-plus"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">New Customers</p>
                    <h3 class="customer-stat-value"><?= number_format((int)($stats['new_today'] ?? 0)) ?></h3>
                    <p class="customer-stat-sub">today</p>
                </div>
            </div>

            <div class="customer-stat-card">
                <div class="customer-stat-icon purple"><i class="fa-solid fa-rotate"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">Returning Customers</p>
                    <h3 class="customer-stat-value"><?= number_format($returningCount) ?></h3>
                    <p class="customer-stat-sub">repeat buyers</p>
                </div>
            </div>

            <div class="customer-stat-card">
                <div class="customer-stat-icon amber"><i class="fa-solid fa-crown"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">VIP Customers</p>
                    <h3 class="customer-stat-value"><?= number_format($vipCount) ?></h3>
                    <p class="customer-stat-sub">high value</p>
                </div>
            </div>

            <div class="customer-stat-card">
                <div class="customer-stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">Risky Customers</p>
                    <h3 class="customer-stat-value"><?= number_format($riskyCount) ?></h3>
                    <p class="customer-stat-sub">needs review</p>
                </div>
            </div>

            <div class="customer-stat-card">
                <div class="customer-stat-icon gray"><i class="fa-solid fa-ban"></i></div>
                <div class="customer-stat-content">
                    <p class="customer-stat-label">Blacklisted</p>
                    <h3 class="customer-stat-value"><?= number_format($blacklistedCount) ?></h3>
                    <p class="customer-stat-sub">no change</p>
                </div>
            </div>
        </section>

        <section class="customer-table-card">

            <div class="customer-toolbar">
                <div class="customer-filter-chips">
                    <a href="<?= BASE_URL ?>/customer.php?filter=all&search=<?= urlencode($search) ?>" class="customer-chip <?= $filter === 'all' ? 'active' : '' ?>">
                        All <span><?= number_format($totalCustomers) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>/customer.php?filter=new&search=<?= urlencode($search) ?>" class="customer-chip <?= $filter === 'new' ? 'active' : '' ?>">
                        New <span><?= number_format((int)($stats['new_today'] ?? 0)) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>/customer.php?filter=returning&search=<?= urlencode($search) ?>" class="customer-chip <?= $filter === 'returning' ? 'active' : '' ?>">
                        Returning <span><?= number_format($returningCount) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>/customer.php?filter=vip&search=<?= urlencode($search) ?>" class="customer-chip <?= $filter === 'vip' ? 'active' : '' ?>">
                        VIP <span><?= number_format($vipCount) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>/customer.php?filter=risky&search=<?= urlencode($search) ?>" class="customer-chip <?= $filter === 'risky' ? 'active' : '' ?>">
                        Risky <span><?= number_format($riskyCount) ?></span>
                    </a>
                </div>

                <div class="customer-toolbar-actions">
                    <form method="GET" action="<?= BASE_URL ?>/customer.php" class="customer-search-form">
                        <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                        <div class="customer-search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input
                                type="text"
                                name="search"
                                placeholder="Search by name, phone, email..."
                                value="<?= htmlspecialchars($search) ?>"
                            >
                        </div>
                    </form>

                    <button class="customer-btn customer-btn-outline" type="button">
                        <i class="fa-solid fa-sliders"></i>
                        Filters
                    </button>

                    <button class="customer-btn customer-btn-outline" type="button">
                        <i class="fa-solid fa-arrow-up-wide-short"></i>
                        Sort
                    </button>

                    <button class="customer-btn customer-btn-primary" type="button" onclick="openModal()">
                        <i class="fa-solid fa-plus"></i>
                        New Customer
                    </button>
                </div>
            </div>

            <div class="customer-table-wrap">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th style="width:50px;"><input type="checkbox"></th>
                            <th>CUSTOMER</th>
                            <th>PHONE</th>
                            <th>ORDERS</th>
                            <th>TOTAL SPENT</th>
                            <th>STATUS</th>
                            <th>RISK SCORE</th>
                            <th>TAGS / GROUPS</th>
                            <th class="text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($filteredCustomers)): ?>
                        <tr>
                            <td colspan="9" class="customer-empty-state">
                                No customers found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($filteredCustomers as $customer): ?>
                            <?php
                            $segment = $customer['segment'];
                            $riskScore = (int)$customer['risk_score'];
                            $locationText = trim(($customer['city'] ?? '') . ', ' . ($customer['country'] ?? ''), ', ');
                            $locationText = $locationText !== '' ? $locationText : 'No location';

                            $statusClass = 'new';
                            $statusText = 'New';

                            if ($segment === 'vip') {
                                $statusClass = 'vip';
                                $statusText = 'VIP';
                            } elseif ($segment === 'returning') {
                                $statusClass = 'returning';
                                $statusText = 'Returning';
                            } elseif ($segment === 'risky') {
                                $statusClass = 'risky';
                                $statusText = 'High Risk';
                            }

                            $riskClass = 'low';
                            if ($riskScore >= 60) {
                                $riskClass = 'high';
                            } elseif ($riskScore >= 30) {
                                $riskClass = 'medium';
                            }

                            $tags = [];
                            if ($segment === 'vip') {
                                $tags[] = ['Bulk Buyer', 'green'];
                                $tags[] = ['Loyal', 'blue'];
                            } elseif ($segment === 'returning') {
                                $tags[] = ['Returning', 'purple'];
                                $tags[] = ['Repeat', 'blue'];
                            } elseif ($segment === 'risky') {
                                $tags[] = ['Late Payments', 'red'];
                                $tags[] = ['Review', 'orange'];
                            } else {
                                $tags[] = ['New', 'green'];
                            }

                            $assignedGroupNames = [];
                            if (!empty($customer['assigned_groups'])) {
                                $assignedGroupNames = array_map('trim', explode(',', $customer['assigned_groups']));
                            }

                            $customerPhoneRaw = trim((string)($customer['phone'] ?? ''));
                            $customerPhoneForTel = preg_replace('/[^0-9\+]/', '', $customerPhoneRaw);
                            $customerPhoneForWhatsapp = preg_replace('/[^0-9]/', '', $customerPhoneRaw);

                            $viewPayload = htmlspecialchars(json_encode([
                                'id' => (int)$customer['id'],
                                'name' => $customer['name'],
                                'email' => $customer['email'] ?: '-',
                                'phone' => $customer['phone'] ?: '-',
                                'city' => $customer['city'] ?: '-',
                                'country' => $customer['country'] ?: '-',
                                'address_line_1' => $customer['address_line_1'] ?: '-',
                                'orders' => (int)$customer['total_orders'],
                                'spent' => number_format((float)$customer['total_spent'], 2),
                                'delivered_rate' => (int)$customer['delivered_rate'],
                                'risk_score' => (int)$customer['risk_score'],
                                'segment' => $customer['segment'],
                                'created_at' => $customer['created_at'],
                                'assigned_groups' => $assignedGroupNames,
                            ]), ENT_QUOTES, 'UTF-8');
                            ?>
                            <tr>
                                <td><input type="checkbox"></td>

                                <td>
                                    <div class="cust-cell">
                                        <div class="cust-avatar">
                                            <?= htmlspecialchars(customerInitials($customer['name'])) ?>
                                        </div>
                                        <div class="cust-meta">
                                            <div class="cust-name"><?= htmlspecialchars($customer['name']) ?></div>
                                            <div class="cust-loc">
                                                <i class="fa-solid fa-location-dot"></i>
                                                <?= htmlspecialchars($locationText) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="cust-phone">
                                        <?= htmlspecialchars($customer['phone'] ?: '-') ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="cust-orders">
                                        <strong><?= (int)$customer['total_orders'] ?></strong>
                                        <span><?= (int)$customer['delivered_rate'] ?>% delivered</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="cust-spent">
                                        <strong>$<?= number_format((float)$customer['total_spent'], 0) ?></strong>
                                        <span>
                                            <?= (int)$customer['total_orders'] > 0 ? 'Avg $' . number_format((float)$customer['total_spent'] / max(1, (int)$customer['total_orders']), 0) . '/order' : 'No orders yet' ?>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="status-pill <?= $statusClass ?>">
                                        <?php if ($statusClass === 'vip'): ?>
                                            <i class="fa-solid fa-crown"></i>
                                        <?php elseif ($statusClass === 'returning'): ?>
                                            <i class="fa-solid fa-rotate"></i>
                                        <?php elseif ($statusClass === 'risky'): ?>
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                        <?php else: ?>
                                            <i class="fa-solid fa-fire"></i>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($statusText) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="risk-score-wrap">
                                        <span class="risk-score-text <?= $riskClass ?>"><?= $riskScore ?>%</span>
                                        <div class="risk-progress">
                                            <div class="risk-progress-bar <?= $riskClass ?>" style="width: <?= $riskScore ?>%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="cust-tags">
                                        <?php foreach ($tags as $tag): ?>
                                            <span class="cust-tag <?= $tag[1] ?>"><?= htmlspecialchars($tag[0]) ?></span>
                                        <?php endforeach; ?>

                                        <?php foreach ($assignedGroupNames as $groupName): ?>
                                            <span class="cust-tag blue"><?= htmlspecialchars($groupName) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>

                                <td class="text-right">
                                    <div class="cust-actions">
                                        <?php if ($customerPhoneForTel !== ''): ?>
                                            <a class="icon-action call" href="tel:<?= htmlspecialchars($customerPhoneForTel) ?>" title="Call">
                                                <i class="fa-solid fa-phone"></i>
                                            </a>
                                        <?php else: ?>
                                            <button class="icon-action call" type="button" title="No phone number" disabled>
                                                <i class="fa-solid fa-phone"></i>
                                            </button>
                                        <?php endif; ?>

                                        <?php if ($customerPhoneForWhatsapp !== ''): ?>
                                            <a class="icon-action whatsapp"
                                               href="https://wa.me/<?= htmlspecialchars($customerPhoneForWhatsapp) ?>"
                                               target="_blank"
                                               title="WhatsApp">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        <?php else: ?>
                                            <button class="icon-action whatsapp" type="button" title="No WhatsApp number" disabled>
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </button>
                                        <?php endif; ?>

                                        <button
                                            class="icon-action view"
                                            type="button"
                                            title="View"
                                            onclick="openCustomerView(this)"
                                            data-customer="<?= $viewPayload ?>"
                                        >
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <div class="cust-more-wrap">
                                            <button class="icon-action more" type="button" title="More" onclick="toggleCustomerMenu(this)">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>

                                            <div class="cust-more-menu">
                                                <button
                                                    type="button"
                                                    class="cust-more-item"
                                                    onclick="openEditCustomerModal(this)"
                                                    data-id="<?= (int)$customer['id'] ?>"
                                                    data-name="<?= htmlspecialchars($customer['name']) ?>"
                                                    data-email="<?= htmlspecialchars($customer['email'] ?? '') ?>"
                                                    data-phone="<?= htmlspecialchars($customer['phone'] ?? '') ?>"
                                                    data-city="<?= htmlspecialchars($customer['city'] ?? '') ?>"
                                                    data-country="<?= htmlspecialchars($customer['country'] ?? '') ?>"
                                                >
                                                    <i class="fa-solid fa-pen"></i>
                                                    Edit
                                                </button>

                                                <?php if ($groupTableExists): ?>
                                                    <button
                                                        type="button"
                                                        class="cust-more-item"
                                                        onclick="openAssignGroupModal(this)"
                                                        data-customer-id="<?= (int)$customer['id'] ?>"
                                                        data-customer-name="<?= htmlspecialchars($customer['name']) ?>"
                                                    >
                                                        <i class="fa-solid fa-layer-group"></i>
                                                        Assign Group
                                                    </button>
                                                <?php endif; ?>

                                                <form method="POST"
                                                      action="<?= BASE_URL ?>/modules/customers/delete.php"
                                                      onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                                    <input type="hidden" name="customer_id" value="<?= (int)$customer['id'] ?>">
                                                    <button type="submit" class="cust-more-item danger">
                                                        <i class="fa-solid fa-trash"></i>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="customer-table-footer">
                <div class="customer-footer-left">
                    Showing <strong><?= count($filteredCustomers) ?></strong> of <strong><?= $totalCustomers ?></strong> customers
                </div>

                <div class="customer-pagination">
                    <?php if ($page > 1): ?>
                        <a class="page-pill" href="<?= BASE_URL ?>/customer.php?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>
                    <?php else: ?>
                        <span class="page-pill disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    <?php endif; ?>

                    <span class="page-pill active"><?= $page ?></span>

                    <?php if ($page < $totalPages): ?>
                        <a class="page-pill" href="<?= BASE_URL ?>/customer.php?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    <?php else: ?>
                        <span class="page-pill disabled"><i class="fa-solid fa-chevron-right"></i></span>
                    <?php endif; ?>
                </div>
            </div>
        </section>

    </main>

    <footer class="dashboard-footer">
        <span>© 2026 OMS Platform</span>
        <span><?= htmlspecialchars($_SESSION['company_name'] ?? 'Company') ?></span>
    </footer>
</div>

<!-- ADD CUSTOMER MODAL -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fa-solid fa-user-plus"></i>
                Add New Customer
            </h3>
            <button class="modal-close" type="button" onclick="closeModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/modules/customers/create.php">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address Line 1</label>
                        <input type="text" name="address_line_1" class="form-input">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-ghost" type="button" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-check"></i>
                    Save Customer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- VIEW CUSTOMER MODAL -->
<div class="modal-overlay" id="viewCustomerModal">
    <div class="modal customer-view-modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fa-solid fa-user"></i>
                Customer Details
            </h3>
            <button class="modal-close" type="button" onclick="closeCustomerViewModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="customer-view-top">
                <div class="customer-view-avatar" id="viewCustomerInitials">CU</div>
                <div>
                    <h3 class="customer-view-name" id="viewCustomerName">-</h3>
                    <p class="customer-view-segment" id="viewCustomerSegment">-</p>
                </div>
            </div>

            <div class="customer-view-grid">
                <div class="customer-view-item">
                    <label>Email</label>
                    <p id="viewCustomerEmail">-</p>
                </div>

                <div class="customer-view-item">
                    <label>Phone</label>
                    <p id="viewCustomerPhone">-</p>
                </div>

                <div class="customer-view-item">
                    <label>City</label>
                    <p id="viewCustomerCity">-</p>
                </div>

                <div class="customer-view-item">
                    <label>Country</label>
                    <p id="viewCustomerCountry">-</p>
                </div>

                <div class="customer-view-item">
                    <label>Address</label>
                    <p id="viewCustomerAddress">-</p>
                </div>

                <div class="customer-view-item">
                    <label>Total Orders</label>
                    <p id="viewCustomerOrders">0</p>
                </div>

                <div class="customer-view-item">
                    <label>Total Spent</label>
                    <p id="viewCustomerSpent">$0.00</p>
                </div>

                <div class="customer-view-item">
                    <label>Delivered Rate</label>
                    <p id="viewCustomerDeliveredRate">0%</p>
                </div>

                <div class="customer-view-item">
                    <label>Risk Score</label>
                    <p id="viewCustomerRisk">0%</p>
                </div>

                <div class="customer-view-item full">
                    <label>Assigned Groups</label>
                    <div id="viewCustomerGroups" class="cust-tags"></div>
                </div>

                <div class="customer-view-item full">
                    <label>Joined At</label>
                    <p id="viewCustomerCreatedAt">-</p>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-ghost" type="button" onclick="closeCustomerViewModal()">Close</button>
        </div>
    </div>
</div>

<!-- EDIT CUSTOMER MODAL -->
<div class="modal-overlay" id="editCustomerModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fa-solid fa-pen"></i>
                Edit Customer
            </h3>
            <button class="modal-close" type="button" onclick="closeEditCustomerModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/modules/customers/update.php">
            <input type="hidden" name="customer_id" id="edit_customer_id">

            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" id="edit_name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" id="edit_country" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" id="edit_city" class="form-input">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-ghost" type="button" onclick="closeEditCustomerModal()">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-check"></i>
                    Update Customer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ASSIGN GROUP MODAL -->
<?php if ($groupTableExists): ?>
<div class="modal-overlay" id="assignGroupModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fa-solid fa-layer-group"></i>
                Assign Customer Group
            </h3>
            <button class="modal-close" type="button" onclick="closeAssignGroupModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/modules/customers/groups/assign.php">
            <input type="hidden" name="customer_id" id="assign_group_customer_id">

            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Customer</label>
                    <input type="text" id="assign_group_customer_name" class="form-input" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Group</label>
                    <select name="group_id" class="form-input" required>
                        <option value="">Choose a group</option>
                        <?php foreach ($customerGroups as $group): ?>
                            <option value="<?= (int)$group['id'] ?>">
                                <?= htmlspecialchars($group['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-ghost" type="button" onclick="closeAssignGroupModal()">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-check"></i>
                    Assign Group
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function openModal() {
    document.getElementById('modalOverlay').classList.add('open');
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
}

function openCustomerView(button) {
    const raw = button.getAttribute('data-customer');
    if (!raw) return;

    const customer = JSON.parse(raw);

    document.getElementById('viewCustomerName').textContent = customer.name || '-';
    document.getElementById('viewCustomerSegment').textContent = customer.segment ? customer.segment.toUpperCase() : '-';
    document.getElementById('viewCustomerEmail').textContent = customer.email || '-';
    document.getElementById('viewCustomerPhone').textContent = customer.phone || '-';
    document.getElementById('viewCustomerCity').textContent = customer.city || '-';
    document.getElementById('viewCustomerCountry').textContent = customer.country || '-';
    document.getElementById('viewCustomerAddress').textContent = customer.address_line_1 || '-';
    document.getElementById('viewCustomerOrders').textContent = customer.orders ?? 0;
    document.getElementById('viewCustomerSpent').textContent = '$' + (customer.spent ?? '0.00');
    document.getElementById('viewCustomerDeliveredRate').textContent = (customer.delivered_rate ?? 0) + '%';
    document.getElementById('viewCustomerRisk').textContent = (customer.risk_score ?? 0) + '%';
    document.getElementById('viewCustomerCreatedAt').textContent = customer.created_at || '-';
    document.getElementById('viewCustomerInitials').textContent = getInitials(customer.name || 'Customer');

    const groupsWrap = document.getElementById('viewCustomerGroups');
    groupsWrap.innerHTML = '';

    if (Array.isArray(customer.assigned_groups) && customer.assigned_groups.length > 0) {
        customer.assigned_groups.forEach(groupName => {
            const span = document.createElement('span');
            span.className = 'cust-tag blue';
            span.textContent = groupName;
            groupsWrap.appendChild(span);
        });
    } else {
        const span = document.createElement('span');
        span.className = 'cust-tag orange';
        span.textContent = 'No Group Assigned';
        groupsWrap.appendChild(span);
    }

    document.getElementById('viewCustomerModal').classList.add('open');
}

function closeCustomerViewModal() {
    document.getElementById('viewCustomerModal').classList.remove('open');
}

function openEditCustomerModal(button) {
    document.getElementById('edit_customer_id').value = button.dataset.id || '';
    document.getElementById('edit_name').value = button.dataset.name || '';
    document.getElementById('edit_email').value = button.dataset.email || '';
    document.getElementById('edit_phone').value = button.dataset.phone || '';
    document.getElementById('edit_city').value = button.dataset.city || '';
    document.getElementById('edit_country').value = button.dataset.country || '';

    closeAllCustomerMenus();
    document.getElementById('editCustomerModal').classList.add('open');
}

function closeEditCustomerModal() {
    document.getElementById('editCustomerModal').classList.remove('open');
}

function openAssignGroupModal(button) {
    const idField = document.getElementById('assign_group_customer_id');
    const nameField = document.getElementById('assign_group_customer_name');
    const modal = document.getElementById('assignGroupModal');

    if (!idField || !nameField || !modal) return;

    idField.value = button.dataset.customerId || '';
    nameField.value = button.dataset.customerName || '';

    closeAllCustomerMenus();
    modal.classList.add('open');
}

function closeAssignGroupModal() {
    const modal = document.getElementById('assignGroupModal');
    if (modal) modal.classList.remove('open');
}

function toggleCustomerMenu(button) {
    const wrap = button.closest('.cust-more-wrap');
    if (!wrap) return;

    const isOpen = wrap.classList.contains('open');
    closeAllCustomerMenus();

    if (!isOpen) {
        wrap.classList.add('open');
    }
}

function closeAllCustomerMenus() {
    document.querySelectorAll('.cust-more-wrap.open').forEach(item => {
        item.classList.remove('open');
    });
}

function getInitials(name) {
    const parts = name.trim().split(/\s+/);
    let initials = '';
    if (parts[0]) initials += parts[0][0].toUpperCase();
    if (parts[1]) initials += parts[1][0].toUpperCase();
    return initials || 'CU';
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.cust-more-wrap')) {
        closeAllCustomerMenus();
    }

    if (e.target.id === 'modalOverlay') closeModal();
    if (e.target.id === 'viewCustomerModal') closeCustomerViewModal();
    if (e.target.id === 'editCustomerModal') closeEditCustomerModal();
    if (e.target.id === 'assignGroupModal') closeAssignGroupModal();
});
</script>

</body>
</html>