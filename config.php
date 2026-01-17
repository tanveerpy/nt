<?php
// config.php

// Helper to determine base URL automatically
if (php_sapi_name() === 'cli') {
    $base_url = ""; // Root relative for static generation
} else {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $base_url = $protocol . "://" . $host . $path;
}

define('SITE_NAME', 'MaterialWeights - Construction Calculator');
define('BASE_URL', $base_url);
define('SITE_DESCRIPTION', 'Free construction material weight and volume calculator. Get density data for concrete, sand, steel, wood, and more.');
?>