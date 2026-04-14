<?php

function upsertProduct(PDO $pdo, int $integrationId, array $row, ?int $categoryId, ?int $brandId): int
{
    $defaultSku = trim((string)($row['variant']['sku'] ?? $row['external_sku'] ?? ''));
    $productName = trim((string)($row['name'] ?? ''));
    $slug = !empty($row['slug']) ? trim((string)$row['slug']) : null;
    $description = $row['description'] ?? null;
    $shortDescription = $row['short_description'] ?? null;
    $productType = $row['product_type'] ?? 'simple';
    $status = $row['status'] ?? 'active';

    if ($productName === '') {
        throw new InvalidArgumentException('Product name is required.');
    }

    // 1) Try by channel mapping first
    $existing = findMappedProduct($pdo, $integrationId, $row);

    if ($existing && !empty($existing['product_id'])) {
        $stmt = $pdo->prepare("
            UPDATE products
            SET category_id = ?,
                brand_id = ?,
                product_type = ?,
                name = ?,
                slug = ?,
                description = ?,
                short_description = ?,
                default_sku = ?,
                status = ?,
                updated_at = NOW()
            WHERE id = ?
        ");

        $stmt->execute([
            $categoryId,
            $brandId,
            $productType,
            $productName,
            $slug,
            $description,
            $shortDescription,
            $defaultSku !== '' ? $defaultSku : null,
            $status,
            (int)$existing['product_id']
        ]);

        return (int)$existing['product_id'];
    }

    // 2) Fallback by default_sku
    if ($defaultSku !== '') {
        $stmt = $pdo->prepare("
            SELECT id
            FROM products
            WHERE default_sku = ?
            LIMIT 1
        ");
        $stmt->execute([$defaultSku]);

        $productId = $stmt->fetchColumn();

        if ($productId) {
            $stmt = $pdo->prepare("
                UPDATE products
                SET category_id = ?,
                    brand_id = ?,
                    product_type = ?,
                    name = ?,
                    slug = ?,
                    description = ?,
                    short_description = ?,
                    status = ?,
                    updated_at = NOW()
                WHERE id = ?
            ");

            $stmt->execute([
                $categoryId,
                $brandId,
                $productType,
                $productName,
                $slug,
                $description,
                $shortDescription,
                $status,
                (int)$productId
            ]);

            return (int)$productId;
        }
    }

    // 3) Insert new product
    $stmt = $pdo->prepare("
        INSERT INTO products (
            category_id,
            brand_id,
            product_type,
            name,
            slug,
            description,
            short_description,
            default_sku,
            status,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ");

    $stmt->execute([
        $categoryId,
        $brandId,
        $productType,
        $productName,
        $slug,
        $description,
        $shortDescription,
        $defaultSku !== '' ? $defaultSku : null,
        $status
    ]);

    return (int)$pdo->lastInsertId();
}