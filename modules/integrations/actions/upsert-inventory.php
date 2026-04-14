<?php

function syncInventory(PDO $pdo, int $variantId, array $inventory): void
{
    $warehouseId = getDefaultWarehouseId($pdo);

    if (!$warehouseId) {
        // Warehouse hi nahi hai to inventory skip kar do
        return;
    }

    $onHandQty = (int)($inventory['on_hand_qty'] ?? 0);
    $reservedQty = (int)($inventory['reserved_qty'] ?? 0);
    $availableQty = array_key_exists('available_qty', $inventory)
        ? (int)$inventory['available_qty']
        : max(0, $onHandQty - $reservedQty);
    $incomingQty = (int)($inventory['incoming_qty'] ?? 0);
    $damagedQty = (int)($inventory['damaged_qty'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT id
        FROM inventory
        WHERE variant_id = ?
          AND warehouse_id = ?
          AND location_id IS NULL
        LIMIT 1
    ");
    $stmt->execute([$variantId, $warehouseId]);

    $existingId = $stmt->fetchColumn();

    if ($existingId) {
        $stmt = $pdo->prepare("
            UPDATE inventory
            SET on_hand_qty = ?,
                reserved_qty = ?,
                available_qty = ?,
                incoming_qty = ?,
                damaged_qty = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([
            $onHandQty,
            $reservedQty,
            $availableQty,
            $incomingQty,
            $damagedQty,
            (int)$existingId
        ]);

        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO inventory (
            variant_id,
            warehouse_id,
            location_id,
            on_hand_qty,
            reserved_qty,
            available_qty,
            incoming_qty,
            damaged_qty,
            updated_at
        ) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $variantId,
        $warehouseId,
        $onHandQty,
        $reservedQty,
        $availableQty,
        $incomingQty,
        $damagedQty
    ]);
}

function getDefaultWarehouseId(PDO $pdo): ?int
{
    $stmt = $pdo->query("
        SELECT id
        FROM warehouses
        WHERE is_default = 1
        ORDER BY id ASC
        LIMIT 1
    ");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['id'])) {
        return (int)$row['id'];
    }

    $stmt = $pdo->query("
        SELECT id
        FROM warehouses
        ORDER BY id ASC
        LIMIT 1
    ");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return ($row && !empty($row['id'])) ? (int)$row['id'] : null;
}