<?php

// Business ka sara text configs/<app>.json ke "site" hisse se aata hai.
function bwk_config() {
    return function_exists('gc_config') ? (gc_config() ?: []) : [];
}

function bwk_site() {
    return bwk_config()['site'] ?? [];
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['flex-width' => true, 'flex-height' => true]);
    add_theme_support('gc-custom-layout');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('bwk', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
    $css = '';
    foreach (bwk_site()['colors'] ?? [] as $name => $value) {
        $color = sanitize_hex_color($value);
        if ($color) $css .= '--' . sanitize_key($name) . ':' . $color . ';';
    }
    if ($css) wp_add_inline_style('bwk', ":root{{$css}}");
});

function bwk_field($post_id, $field) {
    $value = get_post_meta($post_id, 'gc_' . $field['key'], true);
    return $value === '' ? '' : ($field['prefix'] ?? '') . $value;
}

function bwk_items_url() {
    return get_post_type_archive_link('gc_item') ?: home_url('/');
}

function bwk_book_url($item_id = 0) {
    return $item_id ? get_permalink($item_id) . '#book' : home_url('/#book');
}

function bwk_tel() {
    return 'tel:' . preg_replace('/[^0-9+]/', '', bwk_site()['phone'] ?? '');
}

function bwk_whatsapp_url() {
    $number = preg_replace('/\D/', '', bwk_site()['whatsapp'] ?? '');
    return $number ? 'https://wa.me/' . $number . '?text=' . rawurlencode('Hello, I visited ' . get_bloginfo('name') . ' website.') : '';
}

function bwk_head($key) {
    $head = bwk_site()['headings'][$key] ?? null;
    if (!$head) return;
    echo '<div class="section-head"><h2>' . esc_html($head[0]) . '</h2>';
    if (!empty($head[1])) echo '<p>' . esc_html($head[1]) . '</p>';
    echo '</div>';
}

function bwk_search_form() {
    $terms = get_terms(['taxonomy' => 'gc_category', 'hide_empty' => true]);
    $label = bwk_config()['category']['singular'] ?? 'Category';
    $q     = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
    $spec  = isset($_GET['spec']) ? sanitize_title(wp_unslash($_GET['spec'])) : '';
    ?>
    <form class="searchbar" method="get" action="<?php echo esc_url(bwk_items_url()); ?>">
        <input type="search" name="q" value="<?php echo esc_attr($q); ?>" placeholder="<?php echo esc_attr(bwk_site()['hero']['search'] ?? 'Search'); ?>" aria-label="Search">
        <select name="spec" aria-label="<?php echo esc_attr($label); ?>">
            <option value="">All <?php echo esc_html($label); ?></option>
            <?php if (!is_wp_error($terms)) foreach ($terms as $term) : ?>
                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($spec, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="bwk-btn">Search</button>
    </form>
    <?php
}
