<?php

function upsertVariant(PDO $pdo, int $integrationId, int $productId, array $row): int
{
    $existing = findMappedProduct($pdo, $integrationId, $row);

    $variant = $row['variant'] ?? [];

    $sku = trim((string)($variant['sku'] ?? $row['external_sku'] ?? ''));
    $barcode = !empty($variant['barcode']) ? trim((string)$variant['barcode']) : null;
    $sellingPrice = (float)($variant['selling_price'] ?? 0);
    $compareAtPrice = isset($variant['compare_at_price']) && $variant['compare_at_price'] !== ''
        ? (float)$variant['compare_at_price']
        : null;
    $costPrice = (float)($variant['cost_price'] ?? 0);
    $weight = isset($variant['weight']) && $variant['weight'] !== '' ? (float)$variant['weight'] : null;
    $length = isset($variant['length']) && $variant['length'] !== '' ? (float)$variant['length'] : null;
    $width = isset($variant['width']) && $variant['width'] !== '' ? (float)$variant['width'] : null;
    $height = isset($variant['height']) && $variant['height'] !== '' ? (float)$variant['height'] : null;
    $imageUrl = !empty($variant['image_url']) ? trim((string)$variant['image_url']) : null;
    $requiresShipping = !empty($variant['requires_shipping']) ? 1 : 0;
    $taxable = !empty($variant['taxable']) ? 1 : 0;
    $status = !empty($variant['status']) ? $variant['status'] : 'active';
    $optionValuesJson = null;

    if (isset($variant['option_values_json'])) {
        if (is_array($variant['option_values_json'])) {
            $optionValuesJson = json_encode($variant['option_values_json'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } else {
            $optionValuesJson = $variant['option_values_json'];
        }
    }

    if ($sku === '') {
        $sku = 'AUTO-' . $productId . '-' . substr(md5(($row['external_product_id'] ?? '') . '|' . ($row['external_variant_id'] ?? '')), 0, 8);
    }

    // 1) Update by mapping if available
    if ($existing && !empty($existing['variant_id'])) {
        $stmt = $pdo->prepare("
            UPDATE product_variants
            SET product_id = ?,
                sku = ?,
                barcode = ?,
                option_values_json = ?,
                cost_price = ?,
                selling_price = ?,
                compare_at_price = ?,
                weight = ?,
                length = ?,
                width = ?,
                height = ?,
                image_url = ?,
                requires_shipping = ?,
                taxable = ?,
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $stmt->execute([
            $productId,
            $sku,
            $barcode,
            $optionValuesJson,
            $costPrice,
            $sellingPrice,
            $compareAtPrice,
            $weight,
            $length,
            $width,
            $height,
            $imageUrl,
            $requiresShipping,
            $taxable,
            $status,
            (int)$existing['variant_id']
        ]);

        return (int)$existing['variant_id'];
    }

    // 2) Fallback by SKU
    if ($sku !== '') {
        $stmt = $pdo->prepare("
            SELECT id
            FROM product_variants
            WHERE sku = ?
            LIMIT 1
        ");
        $stmt->execute([$sku]);

        $variantId = $stmt->fetchColumn();

        if ($variantId) {
            $stmt = $pdo->prepare("
                UPDATE product_variants
                SET product_id = ?,
                    barcode = ?,
                    option_values_json = ?,
                    cost_price = ?,
                    selling_price = ?,
                    compare_at_price = ?,
                    weight = ?,
                    length = ?,
                    width = ?,
                    height = ?,
                    image_url = ?,
                    requires_shipping = ?,
                    taxable = ?,
                    status = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([
                $productId,
                $barcode,
                $optionValuesJson,
                $costPrice,
                $sellingPrice,
                $compareAtPrice,
                $weight,
                $length,
                $width,
                $height,
                $imageUrl,
                $requiresShipping,
                $taxable,
                $status,
                (int)$variantId
            ]);

            return (int)$variantId;
        }
    }

    // 3) Insert new variant
    $stmt = $pdo->prepare("
        INSERT INTO product_variants (
            product_id,
            sku,
            barcode,
            option_values_json,
            cost_price,
            selling_price,
            compare_at_price,
            weight,
            length,
            width,
            height,
            image_url,
            requires_shipping,
            taxable,
            status,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    $stmt->execute([
        $productId,
        $sku,
        $barcode,
        $optionValuesJson,
        $costPrice,
        $sellingPrice,
        $compareAtPrice,
        $weight,
        $length,
        $width,
        $height,
        $imageUrl,
        $requiresShipping,
        $taxable,
        $status
    ]);

    return (int)$pdo->lastInsertId();
}