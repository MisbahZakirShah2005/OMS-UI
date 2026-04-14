<?php

require_once __DIR__ . '/helpers.php';

$integrations = getActiveProductIntegrations();

foreach ($integrations as $integration) {
    $url = "/modules/integrations/sync-products.php?integration_id=" . $integration['id'];
    echo "<div>Syncing: {$integration['integration_name']} ({$integration['integration_type']})</div>";
    echo "<iframe src='{$url}' style='width:100%;height:80px;border:1px solid #ddd;margin-bottom:10px;'></iframe>";
}