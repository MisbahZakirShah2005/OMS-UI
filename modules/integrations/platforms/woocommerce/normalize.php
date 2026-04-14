<?php

function normalizeWooCommerceProduct(array $product): array
{
    $rows = [];

    $base = [
        'external_product_id' => (string)($product['id'] ?? ''),
        'name' => $product['name'] ?? '',
        'slug' => $product['slug'] ?? null,
        'description' => $product['description'] ?? null,
        'short_description' => $product['short_description'] ?? null,
        'category_name' => $product['categories'][0]['name'] ?? null,
        'brand_name' => null,
        'status' => !empty($product['status']) && $product['status'] === 'publish' ? 'active' : 'inactive',
    ];

    $images = [];
    if (!empty($product['images']) && is_array($product['images'])) {
        foreach ($product['images'] as $img) {
            if (!empty($img['src'])) {
                $images[] = ['image_url' => $img['src']];
            }
        }
    }

    if (($product['type'] ?? 'simple') === 'simple') {
        $rows[] = [
            'external_product_id' => $base['external_product_id'],
            'external_variant_id' => null,
            'external_sku' => $product['sku'] ?? null,
            'product_type' => 'simple',
            'name' => $base['name'],
            'slug' => $base['slug'],
            'description' => $base['description'],
            'short_description' => $base['short_description'],
            'category_name' => $base['category_name'],
            'brand_name' => $base['brand_name'],
            'status' => $base['status'],
            'variant' => [
                'sku' => $product['sku'] ?? ('woo-simple-' . $product['id']),
                'barcode' => null,
                'selling_price' => (float)($product['price'] ?? 0),
                'compare_at_price' => !empty($product['regular_price']) ? (float)$product['regular_price'] : null,
                'cost_price' => 0,
                'weight' => !empty($product['weight']) ? (float)$product['weight'] : null,
                'length' => !empty($product['dimensions']['length']) ? (float)$product['dimensions']['length'] : null,
                'width' => !empty($product['dimensions']['width']) ? (float)$product['dimensions']['width'] : null,
                'height' => !empty($product['dimensions']['height']) ? (float)$product['dimensions']['height'] : null,
                'image_url' => $product['images'][0]['src'] ?? null,
                'requires_shipping' => !empty($product['virtual']) ? 0 : 1,
                'taxable' => (($product['tax_status'] ?? 'taxable') === 'none') ? 0 : 1,
                'status' => 'active',
                'option_values_json' => null,
            ],
            'images' => $images,
            'inventory' => [
                'on_hand_qty' => (int)($product['stock_quantity'] ?? 0),
                'reserved_qty' => 0,
                'available_qty' => (int)($product['stock_quantity'] ?? 0),
                'incoming_qty' => 0,
                'damaged_qty' => 0,
            ],
        ];
    }

    return $rows;
}