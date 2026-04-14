<?php
require_once __DIR__ . '/../../helpers.php';

if (!function_exists('getCredentialValue')) {
    throw new RuntimeException(
        'getCredentialValue not loaded. Expected file: ' . realpath(__DIR__ . '/../../helpers.php')
    );
}

function fetchWooCommerceProducts(PDO $pdo, array $integration): array
{
    $consumerKey = getCredentialValue($pdo, (int)$integration['id'], 'consumer_key');
    $consumerSecret = getCredentialValue($pdo, (int)$integration['id'], 'consumer_secret');

    if (!$consumerKey || !$consumerSecret) {
        throw new RuntimeException('WooCommerce credentials missing.');
    }

    $baseUrl = rtrim((string)$integration['store_url'], '/');
    $page = 1;
    $perPage = 100;
    $allProducts = [];

    do {
        $endpoint = $baseUrl . "/wp-json/wc/v3/products?" . http_build_query([
            'per_page' => $perPage,
            'page' => $page,
            'consumer_key' => $consumerKey,
            'consumer_secret' => $consumerSecret,
        ]);

        $response = apiGetJson($endpoint);

        if (!is_array($response)) {
            throw new RuntimeException('Invalid WooCommerce response.');
        }

        if (isset($response['code'])) {
            throw new RuntimeException(
                'WooCommerce API error: ' . ($response['message'] ?? 'Unknown error')
            );
        }

        if (empty($response)) {
            break;
        }

        foreach ($response as $item) {
            if (is_array($item)) {
                $allProducts[] = $item;
            }
        }

        $page++;
    } while (count($response) === $perPage);

    return $allProducts;
}