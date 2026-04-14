<?php
// config/app.php

// Start session (VERY IMPORTANT)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// App basic info
define('APP_NAME', 'OMS Platform');
define('BASE_URL', 'http://localhost/oms_saas');
define('ROOT_DOMAIN', 'deeptalkintuitivereadings.com');

// Environment
define('LOCAL_ENV', true);

// Timezone (important for DB timestamps)
date_default_timezone_set('Asia/Karachi');

// Error reporting (only for local)
if (LOCAL_ENV) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}