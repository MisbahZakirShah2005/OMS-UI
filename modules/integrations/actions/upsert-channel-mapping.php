<?php

function upsertProductChannelMapping(PDO $pdo, int $integrationId, int $productId, ?int $variantId, array $row): void
{
    $externalProductId = !empty($row['external_product_id']) ? (string)$row['external_product_id'] : null;
    $externalVariantId = !empty($row['external_variant_id']) ? (string)$row['external_variant_id'] : null;
    $externalSku = !empty($row['external_sku']) ? (string)$row['external_sku'] : null;
    $listingStatus = !empty($row['status']) ? (string)$row['status'] : null;

    if ($externalProductId === null) {
        return;
    }

    $stmt = $pdo->prepare("
        SELECT id
        FROM product_channel_mappings
        WHERE integration_id = ?
          AND external_product_id = ?
          AND (
                (external_variant_id IS NULL AND ? IS NULL)
                OR external_variant_id = ?
              )
        LIMIT 1
    ");

    $stmt->execute([
        $integrationId,
        $externalProductId,
        $externalVariantId,
        $externalVariantId
    ]);

    $mappingId = $stmt->fetchColumn();

    if ($mappingId) {
        $updateStmt = $pdo->prepare("
            UPDATE product_channel_mappings
            SET product_id = ?,
                variant_id = ?,
                external_sku = ?,
                listing_status = ?,
                last_synced_at = NOW(),
                updated_at = NOW()
            WHERE id = ?
        ");

        $updateStmt->execute([
            $productId,
            $variantId,
            $externalSku,
            $listingStatus,
            (int)$mappingId
        ]);

        return;
    }

    $insertStmt = $pdo->prepare("
        INSERT INTO product_channel_mappings (
            integration_id,
            product_id,
            variant_id,
            external_product_id,
            external_variant_id,
            external_sku,
            listing_status,
            last_synced_at,
            created_at,
            updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), NOW())
    ");

    $insertStmt->execute([
        $integrationId,
        $productId,
        $variantId,
        $externalProductId,
        $externalVariantId,
        $externalSku,
        $listingStatus
    ]);
}