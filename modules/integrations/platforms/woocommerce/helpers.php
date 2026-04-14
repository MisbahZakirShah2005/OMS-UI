<?php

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