<?php

function findMappedProduct(PDO $pdo, int $integrationId, array $row): ?array
{
    $externalProductId = $row['external_product_id'] ?? null;
    $externalVariantId = $row['external_variant_id'] ?? null;

    if (!$externalProductId) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT product_id, variant_id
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
        (string)$externalProductId,
        $externalVariantId,
        $externalVariantId
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ?: null;
}