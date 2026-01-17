<?php
require_once 'config.php';
require_once 'router.php';

$materials = load_materials();
$blog_posts = load_blog_posts(); // Load blog data

$page = get_current_page_type();
$current_material = null;
$current_post = null;

// Routing Logic
if ($page === 'calculator') {
    if (isset($_GET['material'])) {
        $current_material = get_material_by_slug($_GET['material'], $materials);
    }
    if (!$current_material) {
        header("HTTP/1.0 404 Not Found");
        $page = '404';
    }
} elseif ($page === 'blog_post') {
    if (isset($_GET['slug'])) {
        $current_post = get_post_by_slug($_GET['slug'], $blog_posts);
    }
    if (!$current_post) {
        header("HTTP/1.0 404 Not Found");
        $page = '404';
    }
} elseif (in_array($page, ['about', 'contact', 'privacy', 'terms', 'sitemap'])) {
    // Valid static pages, do nothing (page type is set)
} else {
    // Unknown page type check (if not caught above)
    if (!in_array($page, ['home', 'calculator', 'blog', 'blog_post', '404'])) {
        // header("HTTP/1.0 404 Not Found"); // Optional: strict 404 for unknown params
        // $page = '404'; // Falling back to home or 404? Let's keep it simple for now and let 'home' default handle or explicit fallthrough
        // Actually, distinct static pages are fine.
    }
}

// SEO & Metadata Setup
$page_title = SITE_NAME;
$meta_desc = SITE_DESCRIPTION;
$canonical_url = BASE_URL;
$og_image = "";

if ($page === 'calculator' && $current_material) {
    $page_title = "Calculate " . $current_material['name'] . " Weight & Volume | " . SITE_NAME;
    $meta_desc = "Instant " . $current_material['name'] . " weight calculator. Formula: Weight = Volume x Density (" . $current_material['density_kg_m3'] . " kg/m3). Ideal for construction and logistics planning.";
    $canonical_url = BASE_URL . "/calculator/" . $current_material['slug'];

    // Check for image
    if (file_exists("images/" . $current_material['slug'] . ".jpg")) {
        $og_image = BASE_URL . "/images/" . $current_material['slug'] . ".jpg";
    }
} elseif ($page === 'blog') {
    $page_title = "Construction Blog & Guides | " . SITE_NAME;
    $meta_desc = "Read our latest guides on construction materials, estimation tips, and engineering basics.";
    $canonical_url = BASE_URL . "/blog";
} elseif ($page === 'blog_post' && $current_post) {
    $page_title = $current_post['title'] . " | " . SITE_NAME;
    $meta_desc = $current_post['excerpt'];
    $canonical_url = BASE_URL . "/blog/" . $current_post['slug'];
} elseif ($page === 'about') {
    $page_title = "About Us | " . SITE_NAME;
    $meta_desc = "Learn about " . SITE_NAME . ", your trusted resource for construction material calculations and engineering data.";
    $canonical_url = BASE_URL . "/about";
} elseif ($page === 'contact') {
    $page_title = "Contact Us | " . SITE_NAME;
    $meta_desc = "Get in touch with the " . SITE_NAME . " team for inquiries, suggestions, or advertising opportunities.";
    $canonical_url = BASE_URL . "/contact";
} elseif ($page === 'privacy') {
    $page_title = "Privacy Policy | " . SITE_NAME;
    $meta_desc = "Privacy Policy for " . SITE_NAME . ".";
    $canonical_url = BASE_URL . "/privacy";
} elseif ($page === 'terms') {
    $page_title = "Terms of Service | " . SITE_NAME;
    $meta_desc = "Terms and Conditions for using " . SITE_NAME . ".";
    $canonical_url = BASE_URL . "/terms";
} elseif ($page === 'sitemap') {
    $page_title = "Sitemap | " . SITE_NAME;
    $meta_desc = "HTML Sitemap for " . SITE_NAME . ".";
    $canonical_url = BASE_URL . "/sitemap";
} elseif ($page === 'home') {
    $page_title = SITE_NAME . " - Construction Material Calculators";
} elseif ($page === '404') {
    $page_title = "Page Not Found | " . SITE_NAME;
}

// Include the view template
include 'template.php';
?>