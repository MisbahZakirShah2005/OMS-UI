<?php
// modules/integrations/platform-router.php

function fetchPlatformProducts(PDO $pdo, array $integration): array
{
    switch ($integration['integration_type']) {
        case 'woocommerce':
            require_once __DIR__ . '/platforms/woocommerce/fetch-products.php';
            return fetchWooCommerceProducts($pdo, $integration);

        case 'shopify':
            require_once __DIR__ . '/platforms/shopify/fetch-products.php';
            return fetchShopifyProducts($pdo, $integration);

        case 'daraz':
            require_once __DIR__ . '/platforms/daraz/fetch-products.php';
            return fetchDarazProducts($pdo, $integration);

        case 'custom':
            require_once __DIR__ . '/platforms/custom/fetch-products.php';
            return fetchCustomProducts($pdo, $integration);

        default:
            throw new InvalidArgumentException(
                'Unsupported integration type for fetching: ' . $integration['integration_type']
            );
    }
}