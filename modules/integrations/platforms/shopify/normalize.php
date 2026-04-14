<?php

function normalizeShopifyProduct(array $product): array
{
    $rows = [];

    $images = [];
    if (!empty($product['images'])) {
        foreach ($product['images'] as $img) {
            if (!empty($img['src'])) {
                $images[] = ['image_url' => $img['src']];
            }
        }
    }

    foreach (($product['variants'] ?? []) as $variant) {
        $rows[] = [
            'external_product_id' => (string)($product['id'] ?? ''),
            'external_variant_id' => (string)($variant['id'] ?? ''),
            'external_sku' => $variant['sku'] ?? null,
            'product_type' => count($product['variants'] ?? []) > 1 ? 'variable' : 'simple',
            'name' => $product['title'] ?? '',
            'slug' => $product['handle'] ?? null,
            'description' => $product['body_html'] ?? null,
            'short_description' => null,
            'category_name' => $product['product_type'] ?? null,
            'brand_name' => $product['vendor'] ?? null,
            'status' => (($product['status'] ?? 'active') === 'active') ? 'active' : 'inactive',
            'variant' => [
                'sku' => $variant['sku'] ?: ('shopify-var-' . $variant['id']),
                'barcode' => $variant['barcode'] ?? null,
                'selling_price' => (float)($variant['price'] ?? 0),
                'compare_at_price' => !empty($variant['compare_at_price']) ? (float)$variant['compare_at_price'] : null,
                'cost_price' => 0,
                'weight' => !empty($variant['weight']) ? (float)$variant['weight'] : null,
                'length' => null,
                'width' => null,
                'height' => null,
                'image_url' => null,
                'requires_shipping' => !empty($variant['requires_shipping']) ? 1 : 0,
                'taxable' => !empty($variant['taxable']) ? 1 : 0,
                'status' => 'active',
                'option_values_json' => json_encode([
                    'option1' => $variant['option1'] ?? null,
                    'option2' => $variant['option2'] ?? null,
                    'option3' => $variant['option3'] ?? null,
                ]),
            ],
            'images' => $images,
            'inventory' => [
                'on_hand_qty' => (int)($variant['inventory_quantity'] ?? 0),
                'reserved_qty' => 0,
                'available_qty' => (int)($variant['inventory_quantity'] ?? 0),
                'incoming_qty' => 0,
                'damaged_qty' => 0,
            ],
        ];
    }

    return $rows;
}