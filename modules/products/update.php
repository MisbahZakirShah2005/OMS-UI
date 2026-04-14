<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/tenant-database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/product.php');
}

$companyId = (int)($_SESSION['company_id'] ?? 0);
$productId = (int)($_POST['product_id'] ?? 0);
$variantId = (int)($_POST['variant_id'] ?? 0);

if ($companyId <= 0 || $productId <= 0) {
    set_flash('error', 'Invalid product update request.');
    redirect(BASE_URL . '/product.php');
}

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

$tenantPdo = getTenantConnection($company['db_name']);

$name = trim($_POST['name'] ?? '');
$sku = trim($_POST['sku'] ?? '');
$barcode = trim($_POST['barcode'] ?? '');
$categoryName = trim($_POST['category_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$costPrice = (float)($_POST['cost_price'] ?? 0);
$sellingPrice = (float)($_POST['selling_price'] ?? 0);
$onHandQty = (int)($_POST['on_hand_qty'] ?? 0);
$status = trim($_POST['status'] ?? 'active');

$allowedStatuses = ['draft', 'active', 'inactive', 'archived'];
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'active';
}

if ($name === '') {
    set_flash('error', 'Product name is required.');
    redirect(BASE_URL . '/product.php');
}

try {
    $tenantPdo->beginTransaction();

    $checkStmt = $tenantPdo->prepare("
        SELECT id
        FROM products
        WHERE id = ?
        LIMIT 1
    ");
    $checkStmt->execute([$productId]);

    if (!$checkStmt->fetchColumn()) {
        throw new RuntimeException('Product not found in tenant database.');
    }

    if ($categoryName !== '') {
        $catStmt = $tenantPdo->prepare("
            SELECT id
            FROM categories
            WHERE name = ?
            LIMIT 1
        ");
        $catStmt->execute([$categoryName]);
        $categoryId = $catStmt->fetchColumn();

        if (!$categoryId) {
            $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $categoryName), '-'));

            $insCat = $tenantPdo->prepare("
                INSERT INTO categories (
                    parent_id,
                    name,
                    slug,
                    status,
                    created_at,
                    updated_at
                ) VALUES (
                    NULL,
                    ?,
                    ?,
                    'active',
                    NOW(),
                    NOW()
                )
            ");
            $insCat->execute([
                $categoryName,
                $slug !== '' ? $slug : 'n-a'
            ]);

            $categoryId = (int)$tenantPdo->lastInsertId();
        } else {
            $categoryId = (int)$categoryId;
        }
    } else {
        $categoryId = null;
    }

    $productSlug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
    if ($productSlug === '') {
        $productSlug = null;
    }

    $updateProduct = $tenantPdo->prepare("
        UPDATE products
        SET category_id = ?,
            name = ?,
            slug = ?,
            description = ?,
            default_sku = ?,
            status = ?,
            updated_at = NOW()
        WHERE id = ?
        LIMIT 1
    ");

    $updateProduct->execute([
        $categoryId,
        $name,
        $productSlug,
        $description !== '' ? $description : null,
        $sku !== '' ? $sku : null,
        $status,
        $productId,
    ]);

    if ($variantId > 0) {
        $variantCheck = $tenantPdo->prepare("
            SELECT id
            FROM product_variants
            WHERE id = ?
              AND product_id = ?
            LIMIT 1
        ");
        $variantCheck->execute([$variantId, $productId]);

        if ($variantCheck->fetchColumn()) {
            $updateVariant = $tenantPdo->prepare("
                UPDATE product_variants
                SET sku = ?,
                    barcode = ?,
                    cost_price = ?,
                    selling_price = ?,
                    updated_at = NOW()
                WHERE id = ?
                LIMIT 1
            ");

            $updateVariant->execute([
                $sku !== '' ? $sku : null,
                $barcode !== '' ? $barcode : null,
                $costPrice,
                $sellingPrice,
                $variantId,
            ]);

            $inventoryStmt = $tenantPdo->prepare("
                SELECT id, reserved_qty
                FROM inventory
                WHERE variant_id = ?
                LIMIT 1
            ");
            $inventoryStmt->execute([$variantId]);
            $inventory = $inventoryStmt->fetch(PDO::FETCH_ASSOC);

            if ($inventory) {
                $reservedQty = (int)($inventory['reserved_qty'] ?? 0);
                $availableQty = max(0, $onHandQty - $reservedQty);

                $updateInv = $tenantPdo->prepare("
                    UPDATE inventory
                    SET on_hand_qty = ?,
                        available_qty = ?,
                        updated_at = NOW()
                    WHERE id = ?
                    LIMIT 1
                ");
                $updateInv->execute([
                    $onHandQty,
                    $availableQty,
                    (int)$inventory['id']
                ]);
            }
        }
    }

    $tenantPdo->commit();
    set_flash('success', 'Product updated successfully.');
} catch (Throwable $e) {
    if ($tenantPdo->inTransaction()) {
        $tenantPdo->rollBack();
    }

    set_flash('error', 'Failed to update product: ' . $e->getMessage());
}

redirect(BASE_URL . '/product.php');