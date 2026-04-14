<?php

function resolveCategoryId(PDO $pdo, ?string $categoryName): ?int
{
    $categoryName = trim((string)$categoryName);

    if ($categoryName === '') {
        return null;
    }

    $slug = makeSlug($categoryName);

    $stmt = $pdo->prepare("
        SELECT id
        FROM categories
        WHERE name = ?
        LIMIT 1
    ");
    $stmt->execute([$categoryName]);

    $existingId = $stmt->fetchColumn();
    if ($existingId) {
        return (int)$existingId;
    }

    $stmt = $pdo->prepare("
        INSERT INTO categories (
            parent_id,
            name,
            slug,
            status,
            created_at,
            updated_at
        ) VALUES (
            NULL,
            ?,
            ?,
            'active',
            NOW(),
            NOW()
        )
    ");
    $stmt->execute([$categoryName, $slug]);

    return (int)$pdo->lastInsertId();
}

function resolveBrandId(PDO $pdo, ?string $brandName): ?int
{
    $brandName = trim((string)$brandName);

    if ($brandName === '') {
        return null;
    }

    $slug = makeSlug($brandName);

    $stmt = $pdo->prepare("
        SELECT id
        FROM brands
        WHERE name = ?
        LIMIT 1
    ");
    $stmt->execute([$brandName]);

    $existingId = $stmt->fetchColumn();
    if ($existingId) {
        return (int)$existingId;
    }

    $stmt = $pdo->prepare("
        INSERT INTO brands (
            name,
            slug,
            status,
            created_at,
            updated_at
        ) VALUES (
            ?,
            ?,
            'active',
            NOW(),
            NOW()
        )
    ");
    $stmt->execute([$brandName, $slug]);

    return (int)$pdo->lastInsertId();
}

function makeSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/i', '-', $value);
    $value = trim($value, '-');

    return $value !== '' ? $value : 'n-a';
}