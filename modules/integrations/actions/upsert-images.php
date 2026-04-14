<?php

function syncProductImages(PDO $pdo, int $productId, ?int $variantId, array $images): void
{
    if (empty($images)) {
        return;
    }

    // Optional cleanup: remove old product-level images before reinsert
    $stmt = $pdo->prepare("
        DELETE FROM product_images
        WHERE product_id = ?
    ");
    $stmt->execute([$productId]);

    $insertStmt = $pdo->prepare("
        INSERT INTO product_images (
            product_id,
            variant_id,
            image_url,
            sort_order,
            created_at
        ) VALUES (?, ?, ?, ?, NOW())
    ");

    $seen = [];
    $sortOrder = 0;

    foreach ($images as $img) {
        $imageUrl = trim((string)($img['image_url'] ?? ''));

        if ($imageUrl === '') {
            continue;
        }

        if (isset($seen[$imageUrl])) {
            continue;
        }

        $seen[$imageUrl] = true;

        $insertStmt->execute([
            $productId,
            $variantId,
            $imageUrl,
            $sortOrder
        ]);

        $sortOrder++;
    }
}