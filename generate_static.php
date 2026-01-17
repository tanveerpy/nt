<?php
// generate_static.php
// Usage: php generate_static.php

// Ensure we are in CLI
if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.");
}

echo "Starting Static Site Generation...\n";

// Define Output Directory
$distDir = __DIR__ . '/dist';
if (!file_exists($distDir)) {
    mkdir($distDir, 0777, true);
}

// Helper to write file
function write_html($path, $content)
{
    global $distDir;
    $fullPath = $distDir . '/' . $path;
    $dir = dirname($fullPath);
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    file_put_contents($fullPath, $content);
    echo "Generated: $path\n";
}

// Helper to capture index.php output
function render_page($page_type, $params = [])
{
    // Reset Globals
    $_GET = array_merge(['page' => $page_type], $params);

    ob_start();
    include 'index.php'; // This executes logic and includes template
    return ob_get_clean();
}

// 1. Static Pages
$static_pages = [
    'home' => 'index.html',
    'about' => 'about.html', // Netlify serves about.html as /about
    'contact' => 'contact.html',
    'privacy' => 'privacy.html',
    'terms' => 'terms.html',
    'sitemap' => 'sitemap.html'
];

foreach ($static_pages as $type => $file) {
    if ($type === 'home' && $file === 'index.html') {
        // Home page needs special handling? No, page=home
        $html = render_page('home');
    } else {
        $html = render_page($type);
    }
    write_html($file, $html);
}

// 2. Blog Index
$html = render_page('blog');
write_html('blog.html', $html); // /blog -> blog.html

// 3. Blog Posts
// Load materials/blog data just to get lists (or rely on what index.php loads, but we need lists to loop)
require_once 'router.php'; // Functions to load data
$blog_posts = load_blog_posts();

foreach ($blog_posts as $post) {
    $slug = $post['slug'];
    $html = render_page('blog_post', ['slug' => $slug]);
    write_html("blog/$slug.html", $html); // /blog/slug -> blog/slug.html
}

// 4. Calculators
$materials = load_materials();
foreach ($materials as $m) {
    $slug = $m['slug'];
    $html = render_page('calculator', ['material' => $slug]);
    write_html("calculator/$slug.html", $html); // /calculator/slug -> calculator/slug.html
}

// 5. Copy Assets
function recurse_copy($src, $dst)
{
    $dir = opendir($src);
    @mkdir($dst);
    while (false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            if (is_dir($src . '/' . $file)) {
                recurse_copy($src . '/' . $file, $dst . '/' . $file);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
    closedir($dir);
}

echo "Copying images...\n";
if (file_exists(__DIR__ . '/images')) {
    recurse_copy(__DIR__ . '/images', $distDir . '/images');
}

// Generate Sitemap.xml too?
// We can just copy sitemap.xml if we generated it, OR use the PHP logic
// But currently we don't have a sitemap.xml generator in index.php (it was sitemap.php)
// Let's capture sitemap.php output
$_SERVER['HTTP_HOST'] = 'indiasalarycalculator.com'; // Fake host for XML
ob_start();
include 'sitemap.php';
$xml = ob_get_clean();
write_html('sitemap.xml', $xml);

echo "Static Site Generation Complete!\n";
?>