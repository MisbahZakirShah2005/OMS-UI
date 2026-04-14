<?php

function shopifyApiGet(PDO $pdo, array $integration, string $endpoint, array $query = [])
{
    $accessToken = getCredentialValue($pdo, $integration['id'], 'access_token');

    if (!$accessToken) {
        throw new RuntimeException('Shopify access token missing.');
    }

    $storeUrl = rtrim($integration['store_url'], '/');

    $url = $storeUrl . "/admin/api/2023-10/" . $endpoint;

    if (!empty($query)) {
        $url .= '?' . http_build_query($query);
    }

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "X-Shopify-Access-Token: {$accessToken}",
            "Content-Type: application/json"
        ],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        throw new RuntimeException('Shopify API request failed: ' . curl_error($ch));
    }

    curl_close($ch);

    if ($httpCode >= 400) {
        throw new RuntimeException("Shopify API HTTP {$httpCode}");
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        throw new RuntimeException('Invalid Shopify API response.');
    }

    return $data;
}