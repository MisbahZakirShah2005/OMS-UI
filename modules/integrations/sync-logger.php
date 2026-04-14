<?php
// modules/integrations/sync-logger.php

function logFailedApiRequest(
    PDO $pdo,
    int $companyId,
    ?int $integrationId,
    string $serviceType,
    string $requestType,
    ?string $endpoint = null,
    $requestPayload = null,
    $responsePayload = null,
    ?int $httpStatusCode = null,
    ?string $errorMessage = null
): void {
    $allowedServiceTypes = ['channel', 'courier', 'internal'];

    if (!in_array($serviceType, $allowedServiceTypes, true)) {
        $serviceType = 'internal';
    }

    $requestPayloadJson = normalizeJsonPayload($requestPayload);
    $responsePayloadJson = normalizeJsonPayload($responsePayload);

    $stmt = $pdo->prepare("
        INSERT INTO failed_api_requests (
            company_id,
            integration_id,
            service_type,
            request_type,
            endpoint,
            request_payload_json,
            response_payload_json,
            http_status_code,
            error_message,
            created_at
        ) VALUES (
            :company_id,
            :integration_id,
            :service_type,
            :request_type,
            :endpoint,
            :request_payload_json,
            :response_payload_json,
            :http_status_code,
            :error_message,
            NOW()
        )
    ");

    $stmt->execute([
        ':company_id' => $companyId,
        ':integration_id' => $integrationId,
        ':service_type' => $serviceType,
        ':request_type' => $requestType,
        ':endpoint' => $endpoint,
        ':request_payload_json' => $requestPayloadJson,
        ':response_payload_json' => $responsePayloadJson,
        ':http_status_code' => $httpStatusCode,
        ':error_message' => $errorMessage,
    ]);
}

function updateIntegrationLastSync(PDO $pdo, int $integrationId): void
{
    $stmt = $pdo->prepare("
        UPDATE integrations
        SET last_sync_at = NOW(),
            updated_at = NOW()
        WHERE id = :integration_id
        LIMIT 1
    ");

    $stmt->execute([
        ':integration_id' => $integrationId,
    ]);
}

function updateSyncState(
    PDO $pdo,
    int $integrationId,
    string $entityType,
    ?string $lastExternalCursor = null,
    ?string $lastSyncedAt = null,
    array $extra = []
): void {
    $allowedEntityTypes = ['products', 'orders', 'inventory', 'customers', 'shipments'];

    if (!in_array($entityType, $allowedEntityTypes, true)) {
        throw new InvalidArgumentException('Invalid sync state entity type.');
    }

    $extraJson = !empty($extra)
        ? json_encode($extra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : null;

    if (!empty($extra) && $extraJson === false) {
        throw new RuntimeException('Failed to encode sync state extra_json.');
    }

    $syncedAt = $lastSyncedAt ?: date('Y-m-d H:i:s');

    $stmt = $pdo->prepare("
        INSERT INTO sync_state (
            integration_id,
            entity_type,
            last_external_cursor,
            last_synced_at,
            extra_json,
            created_at,
            updated_at
        ) VALUES (
            :integration_id,
            :entity_type,
            :last_external_cursor,
            :last_synced_at,
            :extra_json,
            NOW(),
            NOW()
        )
        ON DUPLICATE KEY UPDATE
            last_external_cursor = VALUES(last_external_cursor),
            last_synced_at = VALUES(last_synced_at),
            extra_json = VALUES(extra_json),
            updated_at = NOW()
    ");

    $stmt->execute([
        ':integration_id' => $integrationId,
        ':entity_type' => $entityType,
        ':last_external_cursor' => $lastExternalCursor,
        ':last_synced_at' => $syncedAt,
        ':extra_json' => $extraJson,
    ]);
}

function markSyncJobRunning(PDO $pdo, int $jobId): void
{
    $stmt = $pdo->prepare("
        UPDATE sync_jobs
        SET status = 'running',
            started_at = NOW(),
            updated_at = NOW()
        WHERE id = :job_id
        LIMIT 1
    ");

    $stmt->execute([
        ':job_id' => $jobId,
    ]);
}

function markSyncJobCompleted(PDO $pdo, int $jobId, array $result = []): void
{
    $resultJson = !empty($result)
        ? json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : null;

    if (!empty($result) && $resultJson === false) {
        throw new RuntimeException('Failed to encode sync job result_json.');
    }

    $stmt = $pdo->prepare("
        UPDATE sync_jobs
        SET status = 'completed',
            result_json = :result_json,
            error_message = NULL,
            finished_at = NOW(),
            updated_at = NOW()
        WHERE id = :job_id
        LIMIT 1
    ");

    $stmt->execute([
        ':job_id' => $jobId,
        ':result_json' => $resultJson,
    ]);
}

function markSyncJobFailed(PDO $pdo, int $jobId, string $errorMessage, array $result = []): void
{
    $resultJson = !empty($result)
        ? json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        : null;

    if (!empty($result) && $resultJson === false) {
        throw new RuntimeException('Failed to encode failed sync job result_json.');
    }

    $stmt = $pdo->prepare("
        UPDATE sync_jobs
        SET status = 'failed',
            result_json = :result_json,
            error_message = :error_message,
            finished_at = NOW(),
            updated_at = NOW()
        WHERE id = :job_id
        LIMIT 1
    ");

    $stmt->execute([
        ':job_id' => $jobId,
        ':result_json' => $resultJson,
        ':error_message' => $errorMessage,
    ]);
}

function incrementSyncJobAttempt(PDO $pdo, int $jobId): void
{
    $stmt = $pdo->prepare("
        UPDATE sync_jobs
        SET attempts = attempts + 1,
            updated_at = NOW()
        WHERE id = :job_id
        LIMIT 1
    ");

    $stmt->execute([
        ':job_id' => $jobId,
    ]);
}

function normalizeJsonPayload($payload): ?string
{
    if ($payload === null || $payload === '') {
        return null;
    }

    if (is_string($payload)) {
        return $payload;
    }

    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($json === false) {
        return null;
    }

    return $json;
}