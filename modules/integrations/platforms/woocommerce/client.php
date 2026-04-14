<?php

function wooApiGet(PDO $pdo, array $integration, string $endpoint, array $query = [])
{
    $consumerKey = getCredentialValue($pdo, $integration['id'], 'consumer_key');
    $consumerSecret = getCredentialValue($pdo, $integration['id'], 'consumer_secret');

    $baseUrl = rtrim($integration['store_url'], '/');

    $query['consumer_key'] = $consumerKey;
    $query['consumer_secret'] = $consumerSecret;

    $url = $baseUrl . '/wp-json/wc/v3/' . $endpoint . '?' . http_build_query($query);

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        throw new RuntimeException('WooCommerce API request failed: ' . curl_error($ch));
    }

    curl_close($ch);

    if ($httpCode >= 400) {
        throw new RuntimeException("WooCommerce API HTTP $httpCode");
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        throw new RuntimeException('Invalid WooCommerce API response.');
    }

    return $data;
}