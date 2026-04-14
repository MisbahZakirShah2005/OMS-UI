<?php
// includes/tenant.php

function get_current_tenant()
{
    if (isset($_GET['tenant']) && $_GET['tenant'] !== '') {
        return strtolower(trim($_GET['tenant']));
    }

    if (isset($_SESSION['tenant']) && $_SESSION['tenant'] !== '') {
        return strtolower(trim($_SESSION['tenant']));
    }

    return null;
}