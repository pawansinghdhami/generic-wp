<?php

defined('ABSPATH') || exit;

// List page par ?q=naam aur ?spec=category-slug se filter.
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) return;
    if (!$query->is_post_type_archive('gc_item') && !$query->is_tax('gc_category')) return;

    $query->set('posts_per_page', 12);
    if (!empty($_GET['q'])) {
        $query->set('s', sanitize_text_field(wp_unslash($_GET['q'])));
    }
    if (!empty($_GET['spec']) && $query->is_post_type_archive('gc_item')) {
        $query->set('tax_query', [['taxonomy' => 'gc_category', 'field' => 'slug', 'terms' => sanitize_title(wp_unslash($_GET['spec']))]]);
    }
});
