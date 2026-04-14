<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/tenant-database.php';

$tenantDbName = $_SESSION['tenant_db'] ?? '';

if ($tenantDbName === '') {
    set_flash('error', 'Tenant database not found.');
    redirect(BASE_URL . '/dashboard.php');
}

$tenantPdo = getTenantConnection($tenantDbName);
$flash = get_flash();

$pageTitle = 'Customer Groups';
$breadcrumbPage = 'Customer Groups';
$dateRangeText = 'Last 30 Days';
$notificationCount = 2;

$stmt = $tenantPdo->query("
    SELECT
        cg.*,
        COUNT(cgm.id) AS total_customers
    FROM customer_groups cg
    LEFT JOIN customer_group_members cgm ON cgm.group_id = cg.id
    GROUP BY cg.id
    ORDER BY cg.id DESC
");
$groups = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'partials/head.php'; ?>
    <title>Customer Groups - <?= htmlspecialchars(APP_NAME) ?></title>
</head>
<body>

<aside class="sidebar" id="sidebar">
    <?php include 'partials/sidebar.php'; ?>
</aside>

<div class="main-wrapper" id="mainWrapper">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>

    <main class="page-content">
        <?php if ($flash): ?>
            <div class="card" style="padding:14px 18px; border-left:4px solid <?= $flash['type'] === 'success' ? '#22c55e' : '#ef4444' ?>;">
                <?= $flash['message']; ?>
            </div>
        <?php endif; ?>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Customer Groups</h2>
                    <p class="card-subtitle">Organize customers by segments</p>
                </div>

                <div class="card-header-actions">
                    <button class="btn btn-primary" type="button" onclick="openGroupModal()">
                        <i class="fa-solid fa-plus"></i>
                        New Group
                    </button>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Group Name</th>
                            <th>Slug</th>
                            <th>Type</th>
                            <th>Total Customers</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($groups)): ?>
                        <tr>
                            <td colspan="7" style="padding:24px; text-align:center; color:#64748b;">
                                No customer groups found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($groups as $index => $group): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= htmlspecialchars($group['name']) ?></strong></td>
                                <td><?= htmlspecialchars($group['slug']) ?></td>
                                <td><?= htmlspecialchars(ucfirst($group['group_type'])) ?></td>
                                <td><?= (int)$group['total_customers'] ?></td>
                                <td>
                                    <span class="status-badge <?= $group['status'] === 'active' ? 'status-delivered' : 'status-pending' ?>">
                                        <?= htmlspecialchars(ucfirst($group['status'])) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($group['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="dashboard-footer">
        <span>© 2026 OMS Platform</span>
        <span><?= htmlspecialchars($_SESSION['company_name'] ?? 'Company') ?></span>
    </footer>
</div>

<div class="modal-overlay" id="groupModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">
                <i class="fa-solid fa-layer-group"></i>
                Create Customer Group
            </h3>
            <button class="modal-close" type="button" onclick="closeGroupModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/modules/customers/groups/create.php">
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Group Name</label>
                    <input type="text" name="name" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-input form-textarea"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Group Type</label>
                        <select name="group_type" class="form-input">
                            <option value="static">Static</option>
                            <option value="dynamic">Dynamic</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Color</label>
                        <input type="text" name="color" class="form-input" placeholder="e.g. blue, green">
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-ghost" type="button" onclick="closeGroupModal()">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <i class="fa-solid fa-check"></i>
                    Save Group
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openGroupModal() {
    document.getElementById('groupModal').classList.add('open');
}

function closeGroupModal() {
    document.getElementById('groupModal').classList.remove('open');
}

document.getElementById('groupModal').addEventListener('click', function(e) {
    if (e.target.id === 'groupModal') {
        closeGroupModal();
    }
});
</script>

</body>
</html>