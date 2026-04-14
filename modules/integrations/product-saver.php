<?php

require_once __DIR__ . '/product-mapping.php';
require_once __DIR__ . '/actions/upsert-category-brand.php';
require_once __DIR__ . '/actions/upsert-product.php';
require_once __DIR__ . '/actions/upsert-variant.php';
require_once __DIR__ . '/actions/upsert-images.php';
require_once __DIR__ . '/actions/upsert-inventory.php';
require_once __DIR__ . '/actions/upsert-channel-mapping.php';

function saveNormalizedProduct(PDO $tenantPdo, array $integration, array $row): void
{
    $tenantPdo->beginTransaction();

    try {
        $categoryId = resolveCategoryId($tenantPdo, $row['category_name'] ?? null);
        $brandId = resolveBrandId($tenantPdo, $row['brand_name'] ?? null);

        $productId = upsertProduct($tenantPdo, (int)$integration['id'], $row, $categoryId, $brandId);
        $variantId = upsertVariant($tenantPdo, (int)$integration['id'], $productId, $row);

        syncProductImages($tenantPdo, $productId, $variantId, $row['images'] ?? []);
        syncInventory($tenantPdo, $variantId, $row['inventory'] ?? []);
        upsertProductChannelMapping($tenantPdo, (int)$integration['id'], $productId, $variantId, $row);

        $tenantPdo->commit();
    } catch (Throwable $e) {
        if ($tenantPdo->inTransaction()) {
            $tenantPdo->rollBack();
        }

        throw $e;
    }
}