<?php

require_once __DIR__ . '/client.php';

function fetchShopifyProducts(PDO $pdo, array $integration): array
{
    $allProducts = [];

    $pageInfo = null;
    $limit = 250; // Shopify max per request

    do {

        $query = [
            'limit' => $limit
        ];

        if ($pageInfo) {
            $query['page_info'] = $pageInfo;
        }

        $response = shopifyApiGet(
            $pdo,
            $integration,
            'products.json',
            $query
        );

        if (!isset($response['products'])) {
            break;
        }

        $products = $response['products'];

        if (empty($products)) {
            break;
        }

        foreach ($products as $product) {
            $allProducts[] = $product;
        }

        // Shopify pagination
        $pageInfo = extractShopifyNextPageInfo();

    } while ($pageInfo);

    return $allProducts;
}