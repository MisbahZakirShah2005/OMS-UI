<?php

function saveIntegrationCredential(PDO $pdo, int $integrationId, string $keyName, ?string $keyValue): void
{
    $keyValue = trim((string)$keyValue);

    if ($keyValue === '') {
        return;
    }

    $stmt = $pdo->prepare("
        INSERT INTO integration_credentials (
            integration_id,
            key_name,
            key_value,
            is_encrypted,
            created_at,
            updated_at
        ) VALUES (
            :integration_id,
            :key_name,
            :key_value,
            0,
            NOW(),
            NOW()
        )
        ON DUPLICATE KEY UPDATE
            key_value = VALUES(key_value),
            is_encrypted = VALUES(is_encrypted),
            updated_at = NOW()
    ");

    $stmt->execute([
        ':integration_id' => $integrationId,
        ':key_name' => $keyName,
        ':key_value' => $keyValue,
    ]);
}

function getCredentialValue(PDO $pdo, int $integrationId, string $keyName): ?string
{
    $stmt = $pdo->prepare("
        SELECT key_value
        FROM integration_credentials
        WHERE integration_id = ?
          AND key_name = ?
        LIMIT 1
    ");

    $stmt->execute([$integrationId, $keyName]);
    $value = $stmt->fetchColumn();

    return $value !== false ? $value : null;
}

function queueIntegrationJob(PDO $pdo, int $companyId, int $integrationId, string $jobType, array $payload = []): void
{
    $allowed = [
        'initial_import',
        'import_products',
        'import_orders',
        'push_inventory',
        'push_fulfillment',
        'fetch_tracking',
        'sync_customers',
        'refresh_auth',
    ];

    if (!in_array($jobType, $allowed, true)) {
        throw new InvalidArgumentException('Invalid job type.');
    }

    $payloadJson = null;

    if (!empty($payload)) {
        $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($payloadJson === false) {
            throw new RuntimeException('Failed to encode sync job payload.');
        }
    }

    $stmt = $pdo->prepare("
        INSERT INTO sync_jobs (
            company_id,
            integration_id,
            job_type,
            status,
            priority,
            payload_json,
            attempts,
            max_attempts,
            scheduled_at,
            created_at,
            updated_at
        ) VALUES (
            :company_id,
            :integration_id,
            :job_type,
            'queued',
            5,
            :payload_json,
            0,
            5,
            NOW(),
            NOW(),
            NOW()
        )
    ");

    $stmt->execute([
        ':company_id' => $companyId,
        ':integration_id' => $integrationId,
        ':job_type' => $jobType,
        ':payload_json' => $payloadJson,
    ]);
}

function apiGetJson(string $url, array $headers = []): array
{
    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 60,
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new RuntimeException('cURL error: ' . curl_error($ch));
    }

    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('API request failed. HTTP ' . $status . ' Response: ' . $response);
    }

    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        throw new RuntimeException('Invalid JSON response');
    }

    return $decoded;
}