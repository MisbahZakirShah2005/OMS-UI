<?php
// includes/functions.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function clean_input($data)
{
    return trim(htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8'));
}

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function set_old($data)
{
    $_SESSION['old'] = $data;
}

function old($key)
{
    return $_SESSION['old'][$key] ?? '';
}

function clear_old()
{
    unset($_SESSION['old']);
}