<?php

/**
 * Opening / redirect file untuk akses root folder (misalnya melalui Apache/XAMPP).
 * Front controller utama Laravel tetap berada di public/index.php demi keamanan
 * agar file .env, database/database.sqlite, vendor/, dan storage/ tidak dapat
 * diakses langsung dari browser.
 */
$target = 'public/';

if (! empty($_SERVER['QUERY_STRING'])) {
    $target .= '?' . $_SERVER['QUERY_STRING'];
}

header('Location: ' . $target, true, 302);
exit;
