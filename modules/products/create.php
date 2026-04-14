<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/tenant-database.php';

require_once __DIR__ . '/../integrations/actions/upsert-category-brand.php';
require_once __DIR__ . '/../integrations/actions/upsert-product.php';
require_once __DIR__ . '/../integrations/actions/upsert-variant.php';
require_once __DIR__ . '/../integrations/actions/upsert-images.php';
require_once __DIR__ . '/../integrations/actions/upsert-inventory.php';
require_once __DIR__ . '/../integrations/product-mapping.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/product.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);

if ($companyId <= 0) {
    set_flash('error', 'Company session not found.');
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| LOAD COMPANY
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare("
    SELECT db_name
    FROM companies
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$companyId]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company || empty($company['db_name'])) {
    set_flash('error', 'Company database not found.');
    redirect(BASE_URL . '/product.php');
}

/*
|--------------------------------------------------------------------------
| TENANT DB
|--------------------------------------------------------------------------
| IMPORTANT:
| If your tenant-database.php provides getTenantPdo($dbName), this will work.
| If it provides a different function name, change only this line.
|--------------------------------------------------------------------------
*/
$tenantPdo = getTenantConnection($company['db_name']);
/*
|--------------------------------------------------------------------------
| INPUTS
|--------------------------------------------------------------------------
*/
$name = trim($_POST['name'] ?? '');
$sku = trim($_POST['sku'] ?? '');
$barcode = trim($_POST['barcode'] ?? '');
$categoryName = trim($_POST['category_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$productType = trim($_POST['product_type'] ?? 'simple');
$costPrice = (float)($_POST['cost_price'] ?? 0);
$sellingPrice = (float)($_POST['selling_price'] ?? 0);
$onHandQty = (int)($_POST['on_hand_qty'] ?? 0);
$isDraft = (int)($_POST['is_draft'] ?? 0) === 1;

if ($name === '') {
    set_flash('error', 'Product name is required.');
    redirect(BASE_URL . '/product.php');
}

$allowedTypes = ['simple', 'bundle', 'service', 'digital'];
if (!in_array($productType, $allowedTypes, true)) {
    $productType = 'simple';
}

$status = $isDraft ? 'draft' : 'active';
$internalType = $productType === 'service' ? 'digital' : $productType;

if ($sku === '') {
    $sku = 'SKU-' . strtoupper(substr(md5($name . microtime(true)), 0, 8));
}

/*
|--------------------------------------------------------------------------
| NORMALIZED ROW
|--------------------------------------------------------------------------
*/
$row = [
    'external_product_id' => null,
    'external_variant_id' => null,
    'external_sku' => $sku,
    'product_type' => $internalType,
    'name' => $name,
    'slug' => makeSlug($name),
    'description' => $description !== '' ? $description : null,
    'short_description' => null,
    'category_name' => $categoryName !== '' ? $categoryName : null,
    'brand_name' => null,
    'status' => $status,
    'variant' => [
        'sku' => $sku,
        'barcode' => $barcode !== '' ? $barcode : null,
        'selling_price' => $sellingPrice,
        'compare_at_price' => null,
        'cost_price' => $costPrice,
        'weight' => null,
        'length' => null,
        'width' => null,
        'height' => null,
        'image_url' => null,
        'requires_shipping' => $productType === 'service' ? 0 : 1,
        'taxable' => 1,
        'status' => 'active',
        'option_values_json' => null,
    ],
    'images' => [],
    'inventory' => [
        'on_hand_qty' => $onHandQty,
        'reserved_qty' => 0,
        'available_qty' => $onHandQty,
        'incoming_qty' => 0,
        'damaged_qty' => 0,
    ],
];

/*
|--------------------------------------------------------------------------
| IMAGE UPLOAD
|--------------------------------------------------------------------------
*/
if (!empty($_FILES['product_image']['tmp_name'])) {
    $uploadDir = __DIR__ . '/../../uploads/products';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('product_', true) . ($ext ? '.' . $ext : '');
    $target = $uploadDir . '/' . $fileName;

    if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target)) {
        $publicPath = BASE_URL . '/uploads/products/' . $fileName;
        $row['variant']['image_url'] = $publicPath;
        $row['images'][] = ['image_url' => $publicPath];
    }
}

/*
|--------------------------------------------------------------------------
| SAVE PRODUCT
|--------------------------------------------------------------------------
*/
$tenantPdo->beginTransaction();

try {
    $categoryId = resolveCategoryId($tenantPdo, $row['category_name']);
    $brandId = resolveBrandId($tenantPdo, $row['brand_name']);

    // manual product = integrationId 0
    $productId = upsertProduct($tenantPdo, 0, $row, $categoryId, $brandId);
    $variantId = upsertVariant($tenantPdo, 0, $productId, $row);

    syncProductImages($tenantPdo, $productId, $variantId, $row['images']);
    syncInventory($tenantPdo, $variantId, $row['inventory']);

    $tenantPdo->commit();

    set_flash(
        'success',
        $isDraft ? 'Product draft saved successfully.' : 'Product created successfully.'
    );
} catch (Throwable $e) {
    if ($tenantPdo->inTransaction()) {
        $tenantPdo->rollBack();
    }

    set_flash('error', 'Failed to create product: ' . $e->getMessage());
}

redirect(BASE_URL . '/product.php');