<?php

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bwk-theme', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
}, 20);

// styles/<GC_APP>.json ho to us business ke colors apne aap lagte hain.
add_filter('wp_theme_json_data_theme', function ($theme_json) {
    $app  = defined('GC_APP') ? GC_APP : 'doctor';
    $file = get_stylesheet_directory() . '/styles/' . sanitize_key($app) . '.json';
    return is_readable($file) ? $theme_json->update_with(json_decode(file_get_contents($file), true)) : $theme_json;
});
