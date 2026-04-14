<?php
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/tenant-database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$flash = get_flash();

$companyId = (int)($_SESSION['company_id'] ?? 0);
if ($companyId <= 0) {
    set_flash('error', 'Company session not found.');
    redirect(BASE_URL . '/dashboard.php');
}

$stmt = $pdo->prepare("
    SELECT id, company_name, db_name
    FROM companies
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$companyId]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    set_flash('error', 'Company not found.');
    redirect(BASE_URL . '/dashboard.php');
}

function resolveTenantPdo(array $company): PDO
{
    global $tenantPdo;

    $dbName = $company['db_name'] ?? '';

    if ($dbName === '') {
        throw new RuntimeException('Tenant database name not found.');
    }

    if (function_exists('getTenantPdo')) {
        return getTenantPdo($dbName);
    }

    if (function_exists('tenantPdo')) {
        return tenantPdo($dbName);
    }

    if (isset($tenantPdo) && $tenantPdo instanceof PDO) {
        return $tenantPdo;
    }

    $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
    $port = defined('DB_PORT') ? DB_PORT : '3306';
    $user = defined('DB_USERNAME') ? DB_USERNAME : (defined('DB_USER') ? DB_USER : 'root');
    $pass = defined('DB_PASSWORD') ? DB_PASSWORD : (defined('DB_PASS') ? DB_PASS : '');

    return new PDO(
        "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}

try {
    $tenantPdo = resolveTenantPdo($company);
} catch (Throwable $e) {
    set_flash('error', 'Tenant DB connection failed: ' . $e->getMessage());
    redirect(BASE_URL . '/dashboard.php');
}

$stats = [
    'total_products' => 0,
    'total_sales_worth' => 0,
    'total_cost_worth' => 0,
    'in_stock' => 0,
    'out_stock' => 0,
    'low_stock' => 0,
    'services' => 0,
];

$statsSql = "
    SELECT
        COUNT(DISTINCT p.id) AS total_products,
        COALESCE(SUM(COALESCE(pv.selling_price, 0) * COALESCE(inv.on_hand_qty, 0)), 0) AS total_sales_worth,
        COALESCE(SUM(COALESCE(pv.cost_price, 0) * COALESCE(inv.on_hand_qty, 0)), 0) AS total_cost_worth,
        COUNT(DISTINCT CASE WHEN COALESCE(inv.on_hand_qty, 0) > 0 THEN p.id END) AS in_stock,
        COUNT(DISTINCT CASE WHEN COALESCE(inv.on_hand_qty, 0) <= 0 THEN p.id END) AS out_stock,
        COUNT(DISTINCT CASE WHEN COALESCE(inv.on_hand_qty, 0) > 0 AND COALESCE(inv.on_hand_qty, 0) <= 5 THEN p.id END) AS low_stock,
        COUNT(DISTINCT CASE WHEN p.product_type IN ('digital','bundle') THEN p.id END) AS services
    FROM products p
    LEFT JOIN product_variants pv ON pv.product_id = p.id
    LEFT JOIN inventory inv ON inv.variant_id = pv.id
";
$statsRow = $tenantPdo->query($statsSql)->fetch();
if ($statsRow) {
    $stats = array_merge($stats, $statsRow);
}

$productSql = "
    SELECT
        p.id AS product_id,
        p.product_type,
        p.name,
        p.slug,
        p.default_sku,
        p.barcode AS product_barcode,
        p.status AS product_status,
        p.created_at,

        c.name AS category_name,
        b.name AS brand_name,

        pv.id AS variant_id,
        pv.sku,
        pv.barcode,
        pv.cost_price,
        pv.selling_price,
        pv.compare_at_price,
        pv.image_url,
        pv.status AS variant_status,

        COALESCE(inv.on_hand_qty, 0) AS on_hand_qty,
        COALESCE(inv.reserved_qty, 0) AS reserved_qty,
        COALESCE(inv.available_qty, 0) AS available_qty,
        COALESCE(inv.incoming_qty, 0) AS incoming_qty,

        w.name AS warehouse_name,
        wl.location_code,

        (
            SELECT COUNT(*)
            FROM order_items oi
            INNER JOIN orders o ON o.id = oi.order_id
            WHERE oi.variant_id = pv.id
              AND o.fulfillment_status = 'unfulfilled'
        ) AS unfulfilled_count,

        (
            SELECT COUNT(*)
            FROM product_channel_mappings pcm
            WHERE pcm.product_id = p.id
        ) AS linked_channels

    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    LEFT JOIN brands b ON b.id = p.brand_id
    LEFT JOIN product_variants pv ON pv.product_id = p.id
    LEFT JOIN inventory inv ON inv.variant_id = pv.id
    LEFT JOIN warehouses w ON w.id = inv.warehouse_id
    LEFT JOIN warehouse_locations wl ON wl.id = inv.location_id
    ORDER BY p.id DESC, pv.id DESC
";
$productRows = $tenantPdo->query($productSql)->fetchAll();

$integrationStmt = $pdo->prepare("
    SELECT id, integration_name, integration_type, status, last_sync_at
    FROM integrations
    WHERE company_id = ?
    ORDER BY id DESC
");
$integrationStmt->execute([$companyId]);
$integrations = $integrationStmt->fetchAll(PDO::FETCH_ASSOC);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'partials/head.php'; ?>
    <title>Products - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/products.css">
</head>
<body>

<aside class="sidebar" id="sidebar">
    <?php include 'partials/sidebar.php'; ?>
</aside>

<main class="main">
  <header class="topbar">
    <header class="top-header">
        <?php include 'partials/topbar.php'; ?>
    </header>
  </header>

  <div class="page-content">

    <?php if ($flash): ?>
      <div class="integration-alert <?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
        <?= e($flash['message']) ?>
      </div>
    <?php endif; ?>

    <div class="page-header">
      <div>
        <h1 class="page-title">Products</h1>
        <p class="page-subtitle">Manage your inventory, bundles and services in one place.</p>
      </div>
      <div class="page-actions">
        <form method="POST" action="<?= BASE_URL ?>/modules/products/sync-all.php" style="display:inline;">
          <button class="btn btn-outline" type="submit">Sync All</button>
        </form>

        <button class="btn btn-green" id="createProductBtn" type="button">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
          </svg>
          <span>Create Product</span>
        </button>

        <div class="step-dots">
          <div class="step-dot done"></div>
          <div class="step-dot done"></div>
          <div class="step-dot active"></div>
        </div>
      </div>
    </div>

    <div class="integration-sync-bar">
      <?php foreach ($integrations as $integration): ?>
        <form method="POST" action="<?= BASE_URL ?>/modules/products/sync-platform.php" style="display:inline;">
          <input type="hidden" name="integration_id" value="<?= (int)$integration['id'] ?>">
          <button type="submit" class="btn btn-outline" <?= $integration['status'] !== 'active' ? 'disabled' : '' ?>>
            Sync <?= e($integration['integration_name']) ?>
          </button>
        </form>
      <?php endforeach; ?>
    </div>

    <div class="summary-grid">

      <div class="summary-card blue">
        <div class="card-icon-wrap blue">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
          </svg>
        </div>
        <div class="card-label">Total Sellable Products</div>
        <div class="card-value"><?= number_format((int)$stats['total_products']) ?></div>
        <div class="card-meta">All active inventory items</div>
        <div class="card-badge neutral">Live data</div>
      </div>

      <div class="summary-card green">
        <div class="card-icon-wrap green">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div class="card-label">Total Worth (Sales Price)</div>
        <div class="card-value">₹<?= number_format((float)$stats['total_sales_worth'], 2) ?></div>
        <div class="card-meta">Based on selling price</div>
        <div class="card-badge neutral">Calculated from stock</div>
      </div>

      <div class="summary-card orange">
        <div class="card-icon-wrap orange">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75"/>
          </svg>
        </div>
        <div class="card-label">Total Worth (Cost Price)</div>
        <div class="card-value">₹<?= number_format((float)$stats['total_cost_worth'], 2) ?></div>
        <div class="card-meta">Based on purchase cost</div>
        <div class="card-badge neutral">Calculated from stock</div>
      </div>

    </div>

    <div class="table-card">

      <div class="tab-bar">
        <div class="tab active" data-tab="all">All <span class="tab-count"><?= count($productRows) ?></span></div>
        <div class="tab" data-tab="instock">In Stock <span class="tab-count"><?= (int)$stats['in_stock'] ?></span></div>
        <div class="tab" data-tab="outstock">Out of Stock <span class="tab-count"><?= (int)$stats['out_stock'] ?></span></div>
        <div class="tab" data-tab="lowstock">Low Stock <span class="tab-count"><?= (int)$stats['low_stock'] ?></span></div>
        <div class="tab" data-tab="services">Services <span class="tab-count"><?= (int)$stats['services'] ?></span></div>
      </div>

      <div class="table-toolbar">
        <div class="search-box">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/>
          </svg>
          <input type="text" id="tableSearch" placeholder="Search by name, SKU, barcode..." />
        </div>
        <div class="toolbar-right">
          <button class="filter-btn" type="button" id="importBtn">Import</button>
          <a class="filter-btn" href="<?= BASE_URL ?>/modules/products/export.php">Export</a>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th><input type="checkbox" class="tbl-check" /></th>
              <th>SKU</th>
              <th>Image</th>
              <th>Name</th>
              <th>Barcode</th>
              <th>Cost Price</th>
              <th>Selling Price</th>
              <th>Location</th>
              <th>On Hand</th>
              <th>Committed</th>
              <th>Available Qty</th>
              <th>Inbound Qty</th>
              <th>Unfulfilled</th>
            </tr>
          </thead>
          <tbody id="productTableBody">
            <?php if (empty($productRows)): ?>
              <tr>
                <td colspan="13" style="padding:0; border:none;">
                  <div class="empty-state">
                    <div class="empty-icon-wrap">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                      </svg>
                    </div>
                    <div class="empty-title">No Products yet</div>
                    <div class="empty-sub">Products will be displayed here when available. Click "Create Product" to add your first product.</div>
                    <button class="btn btn-green" style="margin-top:18px;" onclick="document.getElementById('createProductBtn').click()">
                      <span>Create First Product</span>
                    </button>
                  </div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($productRows as $row): ?>
                <?php
                  $location = trim((string)(($row['warehouse_name'] ?? '') . (!empty($row['location_code']) ? ' / ' . $row['location_code'] : '')));
                  $img = $row['image_url'] ?: (BASE_URL . '/assets/images/placeholder.png');
                  $tabType = 'instock';
                  if ((int)$row['available_qty'] <= 0) {
                      $tabType = 'outstock';
                  } elseif ((int)$row['available_qty'] <= 5) {
                      $tabType = 'lowstock';
                  }
                  $serviceType = in_array($row['product_type'], ['bundle', 'digital'], true) ? 'services' : '';
                ?>
                <tr
                  class="product-row"
                  data-name="<?= e(strtolower((string)$row['name'])) ?>"
                  data-sku="<?= e(strtolower((string)($row['sku'] ?: $row['default_sku']))) ?>"
                  data-barcode="<?= e(strtolower((string)($row['barcode'] ?: $row['product_barcode']))) ?>"
                  data-tab="<?= e($tabType) ?>"
                  data-service="<?= e($serviceType) ?>"
                >
                  <td><input type="checkbox" class="tbl-check" /></td>
                  <td><?= e($row['sku'] ?: $row['default_sku'] ?: '-') ?></td>
                  <td><img src="<?= e($img) ?>" alt="Product" class="product-thumb"></td>
                  <td>
                    <strong><?= e($row['name']) ?></strong><br>
                    <small>
                      <?= e($row['category_name'] ?: 'Uncategorized') ?>
                      <?= !empty($row['brand_name']) ? ' · ' . e($row['brand_name']) : '' ?>
                    </small>
                  </td>
                  <td><?= e($row['barcode'] ?: $row['product_barcode'] ?: '-') ?></td>
                  <td>₹<?= number_format((float)$row['cost_price'], 2) ?></td>
                  <td>₹<?= number_format((float)$row['selling_price'], 2) ?></td>
                  <td><?= e($location ?: '-') ?></td>
                  <td><?= (int)$row['on_hand_qty'] ?></td>
                  <td><?= (int)$row['reserved_qty'] ?></td>
                  <td><?= (int)$row['available_qty'] ?></td>
                  <td><?= (int)$row['incoming_qty'] ?></td>
                  <td><?= (int)$row['unfulfilled_count'] ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>

<div class="modal-overlay" id="typeModalOverlay">
  <div class="type-modal" id="typeModal">
    <div class="modal-header">
      <div>
        <div class="modal-title">Select Product Type</div>
        <div class="modal-subtitle">Choose the type of product you want to create</div>
      </div>
      <button class="modal-close" id="closeTypeModal" type="button">×</button>
    </div>
    <div class="modal-body">
      <div class="info-box">
        <p>Select the type that best describes your product.</p>
      </div>
      <div class="type-cards">
        <div class="type-card" data-type="simple" id="typeCard_simple">
          <div class="type-card-info">
            <div class="type-card-name">Simple Inventory</div>
            <div class="type-card-desc">Trackable inventory product.</div>
          </div>
        </div>

        <div class="type-card" data-type="bundle" id="typeCard_bundle">
          <div class="type-card-info">
            <div class="type-card-name">Bundle</div>
            <div class="type-card-desc">Collection of items sold together.</div>
          </div>
        </div>

        <div class="type-card" data-type="service" id="typeCard_service">
          <div class="type-card-info">
            <div class="type-card-name">Service</div>
            <div class="type-card-desc">Non-stock service item.</div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" id="cancelTypeModal" type="button">Cancel</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="formModalOverlay">
  <div class="form-modal" id="formModal">
    <form method="POST" action="<?= BASE_URL ?>/modules/products/create.php" enctype="multipart/form-data" id="productCreateForm">
      <input type="hidden" name="product_type" id="productTypeInput" value="simple">
      <input type="hidden" name="is_draft" id="isDraftInput" value="0">

      <div class="form-modal-header">
        <div style="display:flex;align-items:center;gap:4px;">
          <h2 class="form-modal-title" id="formModalTitle">Create Product</h2>
          <span class="form-type-badge badge-blue" id="formTypeBadge">Simple Inventory</span>
        </div>
        <div class="form-header-actions">
          <button class="modal-close" id="closeFormModal" type="button">×</button>
        </div>
      </div>

      <div class="form-body">

        <div class="form-tabs">
          <div class="form-tab active" data-ftab="basicinfo">Basic Info</div>
          <div class="form-tab" data-ftab="prices">Prices &amp; Stock</div>
          <div class="form-tab" data-ftab="moreinfo">More Info</div>
        </div>

        <div class="form-panel active" id="panel_basicinfo">
          <div class="form-grid">
            <div style="grid-column: span 2; display:flex; flex-direction:column; gap:18px;">

              <div class="form-section">
                <div class="form-section-title">Product Identity</div>
                <div class="form-grid-2">

                  <div class="form-group sku-row">
                    <label class="form-label">SKU</label>
                    <input type="text" class="form-control" id="skuInput" name="sku" placeholder="e.g. SKU-001" />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Barcode</label>
                    <input type="text" class="form-control" id="barcodeInput" name="barcode" placeholder="EAN / UPC barcode" />
                  </div>

                  <div class="form-group form-col-span-2">
                    <label class="form-label">Product Name <span class="required">*</span></label>
                    <input type="text" class="form-control" id="productNameInput" name="name" placeholder="Enter product name" />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" name="category_name" placeholder="Category name" />
                  </div>

                  <div class="form-group">
                    <label class="form-label">Product Image</label>
                    <input type="file" class="form-control" name="product_image" accept="image/*" />
                  </div>

                </div>
              </div>

              <div class="form-section">
                <div class="form-section-title">Description</div>
                <div class="form-group">
                  <label class="form-label">Product Description</label>
                  <textarea class="form-control" name="description" placeholder="Describe the product..." rows="4"></textarea>
                </div>
              </div>

            </div>
          </div>
        </div>

        <div class="form-panel" id="panel_prices" style="display:none;">
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label">Cost Price</label>
              <input type="number" step="0.01" class="form-control" name="cost_price" placeholder="0.00">
            </div>

            <div class="form-group">
              <label class="form-label">Selling Price</label>
              <input type="number" step="0.01" class="form-control" name="selling_price" placeholder="0.00">
            </div>

            <div class="form-group">
              <label class="form-label">On Hand Qty</label>
              <input type="number" class="form-control" name="on_hand_qty" placeholder="0">
            </div>
          </div>
        </div>

        <div class="form-panel" id="panel_moreinfo" style="display:none;">
          <div class="form-group">
            <label class="form-label">Notes</label>
            <textarea class="form-control" placeholder="Optional notes..." rows="4"></textarea>
          </div>
        </div>

      </div>

      <div class="modal-footer product-modal-footer">
        <div>
          <button class="btn btn-outline" id="backToTypeBtn" type="button">Back</button>
        </div>
        <div class="footer-btn-group">
          <button class="btn btn-outline" id="saveDraftBtn" type="button">Save Draft</button>
          <button class="btn btn-green" id="saveProductBtn" type="submit">Save & Create</button>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
let selectedType = null;

const typeConfig = {
  simple: { title: 'Create Product', badge: 'Simple Inventory' },
  bundle: { title: 'Create Bundle', badge: 'Bundle' },
  service: { title: 'Create Service', badge: 'Service' }
};

function openModal(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal(id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.classList.remove('open');
  document.body.style.overflow = '';
}

function showToast(message, type = 'default') {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<span>${message}</span>`;
  container.appendChild(toast);

  setTimeout(() => toast.remove(), 3000);
}

document.getElementById('createProductBtn')?.addEventListener('click', () => {
  selectedType = null;
  document.querySelectorAll('.type-card').forEach(c => c.classList.remove('selected'));
  openModal('typeModalOverlay');
});

document.getElementById('closeTypeModal')?.addEventListener('click', () => closeModal('typeModalOverlay'));
document.getElementById('cancelTypeModal')?.addEventListener('click', () => closeModal('typeModalOverlay'));
document.getElementById('closeFormModal')?.addEventListener('click', () => closeModal('formModalOverlay'));

document.querySelectorAll('.type-card').forEach(card => {
  card.addEventListener('click', () => {
    document.querySelectorAll('.type-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');

    selectedType = card.getAttribute('data-type');
    const cfg = typeConfig[selectedType] || typeConfig.simple;

    document.getElementById('formModalTitle').textContent = cfg.title;
    document.getElementById('formTypeBadge').textContent = cfg.badge;
    document.getElementById('productTypeInput').value = selectedType;

    closeModal('typeModalOverlay');
    setTimeout(() => openModal('formModalOverlay'), 80);
  });
});

document.getElementById('backToTypeBtn')?.addEventListener('click', () => {
  closeModal('formModalOverlay');
  setTimeout(() => openModal('typeModalOverlay'), 80);
});

document.getElementById('saveDraftBtn')?.addEventListener('click', () => {
  document.getElementById('isDraftInput').value = '1';
  document.getElementById('productCreateForm').submit();
});

document.querySelectorAll('.form-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');

    const target = tab.getAttribute('data-ftab');
    document.querySelectorAll('.form-panel').forEach(panel => panel.style.display = 'none');

    if (target === 'basicinfo') document.getElementById('panel_basicinfo').style.display = '';
    if (target === 'prices') document.getElementById('panel_prices').style.display = '';
    if (target === 'moreinfo') document.getElementById('panel_moreinfo').style.display = '';
  });
});

document.getElementById('tableSearch')?.addEventListener('input', function () {
  const query = this.value.toLowerCase().trim();

  document.querySelectorAll('.product-row').forEach(row => {
    const haystack = `${row.dataset.name} ${row.dataset.sku} ${row.dataset.barcode}`;
    row.style.display = haystack.includes(query) ? '' : 'none';
  });
});

document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');

    const key = tab.getAttribute('data-tab');

    document.querySelectorAll('.product-row').forEach(row => {
      if (key === 'all') {
        row.style.display = '';
        return;
      }

      if (key === 'services') {
        row.style.display = row.dataset.service === 'services' ? '' : 'none';
        return;
      }

      row.style.display = row.dataset.tab === key ? '' : 'none';
    });
  });
});

document.getElementById('importBtn')?.addEventListener('click', () => {
  showToast('Import feature can be connected next.', 'default');
});
</script>

</body>
</html>