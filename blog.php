<?php
// Fallback for servers where mod_rewrite is failing for /blog
require_once 'config.php';

// Set the page parameter manually
$_GET['page'] = 'blog';

// If there's a slug, we need to extract it, but usually this file is only hit for /blog
// For /blog/slug, mod_rewrite is essential.

require 'index.php';
?>