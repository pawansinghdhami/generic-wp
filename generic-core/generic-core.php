<?php

/**
 * Plugin Name: Generic Core
 * Description: Config se chalne wala listing plugin.
 * Version: 0.1.0
 */

defined('ABSPATH') || exit;
require __DIR__ . '/cards.php';
require __DIR__ . '/demo.php';
require __DIR__ . '/search.php';
require __DIR__ . '/booking.php';

function gc_config()
{
    $app  = defined('GC_APP') ? GC_APP : 'doctor';
    $file = __DIR__ . '/configs/' . sanitize_key($app) . '.json';
    return is_readable($file) ? json_decode(file_get_contents($file), true) : null;
}

function gc_register()
{
    $c = gc_config();
    if (!$c) return;

    register_post_type('gc_item', [
        'labels' => [
            'name'          => $c['item']['plural'],
            'singular_name' => $c['item']['singular'],
            'add_new_item'  => 'Add New ' . $c['item']['singular'],
            'edit_item'     => 'Edit ' . $c['item']['singular'],
        ],
        'public'       => true,
        'has_archive'  => true,
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail'],
        'rewrite'      => ['slug' => $c['item']['slug']],
    ]);

    register_taxonomy('gc_category', 'gc_item', [
        'labels'            => [
            'name'          => $c['category']['singular'],
            'singular_name' => $c['category']['singular'],
            'add_new_item'  => 'Add New ' . $c['category']['singular'],
        ],
        'hierarchical'      => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => ['slug' => $c['category']['slug']],
    ]);
}
add_action('init', 'gc_register');
register_activation_hook(__FILE__, function () {
    gc_register();
    flush_rewrite_rules();
});

add_action('admin_notices', function () {
    if (!gc_config()) {
        echo '<div class="notice notice-error"><p>Generic Core: config file missing ya JSON galat hai.</p></div>';
    }
});

add_action('add_meta_boxes', function () {
    $c = gc_config();
    if (!$c) return;
    add_meta_box('gc_fields', $c['item']['singular'] . ' Details', 'gc_render_fields', 'gc_item');
});

function gc_render_fields(WP_Post $post)
{
    wp_nonce_field('gc_save', 'gc_nonce');
    foreach (gc_config()['fields'] as $f) {
        $name = 'gc_' . $f['key'];
        printf(
            '<p><label for="%1$s">%2$s</label><br><input class="widefat" type="%3$s" id="%1$s" name="%1$s" value="%4$s"></p>',
            esc_attr($name),
            esc_html($f['label']),
            esc_attr($f['type']),
            esc_attr(get_post_meta($post->ID, $name, true))
        );
    }
}

add_action('save_post_gc_item', function ($post_id) {
    $c = gc_config();
    if (!$c || !isset($_POST['gc_nonce']) || !wp_verify_nonce($_POST['gc_nonce'], 'gc_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    foreach ($c['fields'] as $f) {
        $name = 'gc_' . $f['key'];
        if (isset($_POST[$name])) {
            update_post_meta($post_id, $name, sanitize_text_field(wp_unslash($_POST[$name])));
        }
    }
});

add_filter('the_content', function ($content) {
    $c = gc_config();
    // Apna layout wali theme fields khud dikhati hai.
    if (!$c || current_theme_supports('gc-custom-layout') || !is_singular('gc_item') || !in_the_loop() || !is_main_query() || post_password_required()) {
        return $content;
    }

    $rows = '';
    $terms = get_the_term_list(get_the_ID(), 'gc_category', '', ', ');
    if ($terms && !is_wp_error($terms)) {
        $rows .= '<li><strong>' . esc_html($c['category']['singular']) . ':</strong> ' . $terms . '</li>';
    }
    foreach ($c['fields'] as $f) {
        $value = get_post_meta(get_the_ID(), 'gc_' . $f['key'], true);
        if ($value !== '') {
            $rows .= '<li><strong>' . esc_html($f['label']) . ':</strong> ' . esc_html($value) . '</li>';
        }
    }
    return $rows ? $content . '<ul>' . $rows . '</ul>' : $content;
});

add_filter('block_core_navigation_render_inner_blocks', function ($blocks) {
    $c = gc_config();
    if (!$c) return $blocks;

    $blocks[] = [
        'blockName'    => 'core/navigation-link',
        'attrs'        => ['label' => $c['item']['plural'], 'url' => get_post_type_archive_link('gc_item')],
        'innerBlocks'  => [],
        'innerHTML'    => '',
        'innerContent' => [],
    ];
    return $blocks;
});
