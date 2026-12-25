<?php

defined('ABSPATH') || exit;

// Appointment / enquiry requests. Sirf naam aur phone jaisi zaroori jaankari li jaati hai.
function gc_booking_config() {
    return gc_config()['site']['booking'] ?? ['title' => 'Send a Request', 'menu' => 'Requests', 'date' => false, 'slots' => []];
}

add_action('init', function () {
    $label = gc_booking_config()['menu'];
    register_post_type('gc_request', [
        'labels'          => ['name' => $label, 'singular_name' => $label],
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-calendar-alt',
        'supports'        => ['title'],
        'capability_type' => 'page',
        'capabilities'    => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'    => true,
    ]);
});

function gc_booking_form($selected = 0) {
    $b     = gc_booking_config();
    $items = get_posts(['post_type' => 'gc_item', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC']);
    $state = isset($_GET['booked']) ? sanitize_key($_GET['booked']) : '';
    $label = gc_config()['item']['singular'] ?? 'Item';
    ?>
    <form class="bwk-form" id="book" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <h3><?php echo esc_html($b['title']); ?></h3>
        <?php if ($state === 'ok') : ?>
            <p class="bwk-alert ok">Thank you! Your request has been received. We will call you to confirm.</p>
        <?php elseif ($state === 'error') : ?>
            <p class="bwk-alert err">Please check your name, phone number and date, then try again.</p>
        <?php endif; ?>
        <input type="hidden" name="action" value="gc_book">
        <?php wp_nonce_field('gc_book', 'gc_book_nonce'); ?>
        <p class="bwk-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
        <label>Your name <input type="text" name="name" maxlength="60" required></label>
        <label>Mobile number <input type="tel" name="phone" maxlength="16" required></label>
        <label><?php echo esc_html($label); ?>
            <select name="item">
                <option value="0">Not sure, please suggest</option>
                <?php foreach ($items as $item) : ?>
                    <option value="<?php echo (int) $item->ID; ?>" <?php selected($selected, $item->ID); ?>><?php echo esc_html($item->post_title); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (!empty($b['date'])) : ?>
            <label>Preferred date <input type="date" name="date" min="<?php echo esc_attr(current_time('Y-m-d')); ?>" required></label>
        <?php endif; ?>
        <?php if (!empty($b['slots'])) : ?>
            <label>Preferred time
                <select name="slot">
                    <?php foreach ($b['slots'] as $slot) : ?>
                        <option><?php echo esc_html($slot); ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <button type="submit" class="bwk-btn">Send Request</button>
    </form>
    <?php
}

function gc_handle_booking() {
    $back = remove_query_arg('booked', wp_get_referer() ?: home_url('/'));
    $done = function ($state) use ($back) {
        wp_safe_redirect(add_query_arg('booked', $state, $back) . '#book');
        exit;
    };

    if (!isset($_POST['gc_book_nonce']) || !wp_verify_nonce($_POST['gc_book_nonce'], 'gc_book')) $done('error');
    if (!empty($_POST['website'])) $done('ok'); // spam bot

    $b     = gc_booking_config();
    $name  = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
    $phone = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $date  = sanitize_text_field(wp_unslash($_POST['date'] ?? ''));
    $slot  = sanitize_text_field(wp_unslash($_POST['slot'] ?? ''));
    $item  = absint($_POST['item'] ?? 0);

    $digits = strlen(preg_replace('/\D/', '', $phone));
    if ($name === '' || $digits < 10 || $digits > 13) $done('error');
    if (!empty($b['date']) && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date < current_time('Y-m-d'))) $done('error');
    if (!in_array($slot, $b['slots'], true)) $slot = '';
    if ($item && get_post_type($item) !== 'gc_item') $item = 0;

    // Ek IP se 10 minute me 5 se zyada request nahi.
    $key   = 'gc_book_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
    $count = (int) get_transient($key);
    if ($count >= 5) $done('error');
    set_transient($key, $count + 1, 10 * MINUTE_IN_SECONDS);

    wp_insert_post([
        'post_type'   => 'gc_request',
        'post_status' => 'private',
        'post_title'  => $name,
        'meta_input'  => ['_gc_phone' => $phone, '_gc_item' => $item, '_gc_date' => $date, '_gc_slot' => $slot, '_gc_status' => 'new'],
    ]);
    $done('ok');
}
add_action('admin_post_gc_book', 'gc_handle_booking');
add_action('admin_post_nopriv_gc_book', 'gc_handle_booking');

add_filter('manage_gc_request_posts_columns', function () {
    return [
        'cb' => '<input type="checkbox">', 'title' => 'Name', 'gc_phone' => 'Phone', 'gc_item' => gc_config()['item']['singular'] ?? 'Item',
        'gc_date' => 'Preferred', 'gc_status' => 'Status', 'date' => 'Received',
    ];
});

add_action('manage_gc_request_posts_custom_column', function ($column, $id) {
    if ($column === 'gc_phone') {
        echo esc_html(get_post_meta($id, '_gc_phone', true));
    } elseif ($column === 'gc_item') {
        $item = (int) get_post_meta($id, '_gc_item', true);
        echo $item ? esc_html(get_the_title($item)) : '—';
    } elseif ($column === 'gc_date') {
        echo esc_html(trim(get_post_meta($id, '_gc_date', true) . ' ' . get_post_meta($id, '_gc_slot', true)) ?: '—');
    } elseif ($column === 'gc_status') {
        $status = get_post_meta($id, '_gc_status', true) ?: 'new';
        $colors = ['new' => '#b26a00', 'confirmed' => '#13795b', 'cancelled' => '#b32d2e'];
        printf('<b style="color:%s">%s</b>', esc_attr($colors[$status] ?? '#000'), esc_html(ucfirst($status)));
    }
}, 10, 2);

add_filter('display_post_states', function ($states, $post) {
    return $post->post_type === 'gc_request' ? [] : $states;
}, 10, 2);

add_filter('post_row_actions', function ($actions, $post) {
    if ($post->post_type !== 'gc_request') return $actions;
    unset($actions['inline hide-if-no-js'], $actions['edit']);
    foreach (['confirmed' => 'Confirm', 'cancelled' => 'Cancel'] as $status => $text) {
        $url = wp_nonce_url(admin_url("admin-post.php?action=gc_status&id={$post->ID}&status=$status"), 'gc_status_' . $post->ID);
        $actions["gc_$status"] = '<a href="' . esc_url($url) . '">' . $text . '</a>';
    }
    return $actions;
}, 10, 2);

add_action('admin_post_gc_status', function () {
    $id     = absint($_GET['id'] ?? 0);
    $status = sanitize_key($_GET['status'] ?? '');
    check_admin_referer('gc_status_' . $id);
    if (!current_user_can('edit_post', $id) || get_post_type($id) !== 'gc_request' || !in_array($status, ['confirmed', 'cancelled'], true)) {
        wp_die('Not allowed');
    }
    update_post_meta($id, '_gc_status', $status);
    wp_safe_redirect(admin_url('edit.php?post_type=gc_request'));
    exit;
});
