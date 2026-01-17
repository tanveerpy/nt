<?php
// router.php

function load_materials()
{
    $json_data = file_get_contents(__DIR__ . '/data/materials.json');
    return json_decode($json_data, true);
}

function get_material_by_slug($slug, $materials)
{
    foreach ($materials as $material) {
        if ($material['slug'] === $slug) {
            return $material;
        }
    }
    return null;
}

function get_current_page_type()
{
    return isset($_GET['page']) ? $_GET['page'] : 'home';
}

// Blog Functions
function load_blog_posts()
{
    $file_path = __DIR__ . '/data/blog.json';
    if (!file_exists($file_path)) {
        return [];
    }
    $json_data = file_get_contents($file_path);
    $posts = json_decode($json_data, true);
    return is_array($posts) ? $posts : [];
}

function get_post_by_slug($slug, $posts)
{
    foreach ($posts as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}
?>