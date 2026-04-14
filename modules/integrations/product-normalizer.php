<?php
// modules/integrations/product-normalizer.php

function normalizePlatformProduct(string $integrationType, array $rawProduct): array
{
    switch ($integrationType) {
        case 'woocommerce':
            require_once __DIR__ . '/platforms/woocommerce/normalize.php';
            return normalizeWooCommerceProduct($rawProduct);

        case 'shopify':
            require_once __DIR__ . '/platforms/shopify/normalize.php';
            return normalizeShopifyProduct($rawProduct);

        case 'daraz':
            require_once __DIR__ . '/platforms/daraz/normalize.php';
            return normalizeDarazProduct($rawProduct);

        case 'custom':
            require_once __DIR__ . '/platforms/custom/normalize.php';
            return normalizeCustomProduct($rawProduct);

        default:
            throw new InvalidArgumentException('Unsupported integration type for normalization: ' . $integrationType);
    }
}

/**
 * Standard normalized product row shape
 *
 * Har platform ka normalize function isi format me array of rows return kare:
 *
 * [
 *   [
 *     'external_product_id' => '123',
 *     'external_variant_id' => '456',
 *     'external_sku'        => 'SKU-001',
 *     'product_type'        => 'simple',
 *     'name'                => 'Product Name',
 *     'slug'                => 'product-name',
 *     'description'         => 'Long description',
 *     'short_description'   => 'Short description',
 *     'category_name'       => 'Category',
 *     'brand_name'          => 'Brand',
 *     'status'              => 'active',
 *
 *     'variant' => [
 *         'sku'                => 'SKU-001',
 *         'barcode'            => null,
 *         'selling_price'      => 1000,
 *         'compare_at_price'   => null,
 *         'cost_price'         => 0,
 *         'weight'             => null,
 *         'length'             => null,
 *         'width'              => null,
 *         'height'             => null,
 *         'image_url'          => null,
 *         'requires_shipping'  => 1,
 *         'taxable'            => 1,
 *         'status'             => 'active',
 *         'option_values_json' => null,
 *     ],
 *
 *     'images' => [
 *         ['image_url' => 'https://example.com/1.jpg'],
 *         ['image_url' => 'https://example.com/2.jpg'],
 *     ],
 *
 *     'inventory' => [
 *         'on_hand_qty'   => 0,
 *         'reserved_qty'  => 0,
 *         'available_qty' => 0,
 *         'incoming_qty'  => 0,
 *         'damaged_qty'   => 0,
 *     ],
 *   ]
 * ]
 */