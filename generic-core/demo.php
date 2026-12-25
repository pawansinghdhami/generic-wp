<?php

defined('ABSPATH') || exit;

// Demo data: demo/<GC_APP>.json. Demo se bani har cheez par _gc_demo mark lagta hai,
// taaki Remove sirf demo cheezein hataye.
function gc_demo_data()
{
    $app  = defined('GC_APP') ? GC_APP : 'doctor';
    $file = __DIR__ . '/demo/' . sanitize_key($app) . '.json';
    return is_readable($file) ? json_decode(file_get_contents($file), true) : null;
}

function gc_demo_remove()
{
    $ids = get_posts([
        'post_type'   => ['gc_item', 'attachment', 'gc_request'],
        'post_status' => 'any',
        'meta_key'    => '_gc_demo',
        'numberposts' => -1,
        'fields'      => 'ids',
    ]);
    foreach ($ids as $id) {
        if (get_post_type($id) === 'attachment') {
            wp_delete_attachment($id, true);
        } else {
            wp_delete_post($id, true);
        }
    }

    $terms = get_terms(['taxonomy' => 'gc_category', 'hide_empty' => false, 'meta_key' => '_gc_demo']);
    foreach ($terms as $term) {
        // Jis category me aapne apna item dala hai, wo rahegi.
        if (get_term($term->term_id)->count === 0) wp_delete_term($term->term_id, 'gc_category');
    }
    delete_option('gc_demo_loaded');
}

function gc_demo_term($name)
{
    $term = term_exists($name, 'gc_category');
    if (!$term) {
        $term = wp_insert_term($name, 'gc_category');
        add_term_meta($term['term_id'], '_gc_demo', 1);
    }
    return (int) $term['term_id'];
}

// demo/images/male/ aur demo/images/female/ me kisi bhi naam ki photos.
function gc_demo_pool($folder)
{
    $files = glob(__DIR__ . "/demo/images/$folder/*") ?: [];
    return array_values(preg_grep('/\.(jpe?g|png|webp)$/i', $files));
}

// Di hui photo, ya demo/images/<item-name>.jpg, warna ek placeholder drawing.
function gc_demo_image($post_id, $title, $shape, $index, $photo = '')
{
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $slug = sanitize_title($title);
    $name = '';
    $candidates = $photo ? [$photo] : array_map(fn($ext) => __DIR__ . "/demo/images/$slug.$ext", ['jpg', 'jpeg', 'png', 'webp']);
    foreach ($candidates as $custom) {
        if (is_readable($custom)) {
            $name = "demo-$slug." . strtolower(pathinfo($custom, PATHINFO_EXTENSION));
            $bits = file_get_contents($custom);
            break;
        }
    }

    if (!$name) {
        if (!function_exists('imagecreatetruecolor')) return;
        // Photo na ho to halka placeholder, taaki page saaf lage.
        $colors = [[223, 236, 247], [222, 242, 236], [236, 230, 246], [249, 233, 225], [229, 234, 243]];
        $img = imagecreatetruecolor(800, 800);
        imagefill($img, 0, 0, imagecolorallocate($img, ...$colors[$index % count($colors)]));
        $shadow = imagecolorallocate($img, 138, 160, 184);
        if ($shape === 'gem') {
            imagefilledpolygon($img, [220, 350, 310, 260, 490, 260, 580, 350, 400, 550], $shadow);
        } else {
            imagefilledellipse($img, 400, 320, 230, 260, $shadow);
            imagefilledarc($img, 400, 800, 560, 620, 180, 360, $shadow, IMG_ARC_PIE);
        }
        ob_start();
        imagepng($img);
        $bits = ob_get_clean();
        $name = "demo-$slug.png";
    }

    $upload = wp_upload_bits($name, null, $bits);
    if ($upload['error']) return;

    $id = wp_insert_attachment(
        ['post_mime_type' => wp_check_filetype($upload['file'])['type'], 'post_title' => $title, 'post_status' => 'inherit'],
        $upload['file'],
        $post_id
    );
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $upload['file']));
    update_post_meta($id, '_gc_demo', 1);
    set_post_thumbnail($post_id, $id);
}

function gc_demo_load($data)
{
    gc_demo_remove();

    $items = $data['items'];
    $pools = ['male' => gc_demo_pool('male'), 'female' => gc_demo_pool('female')];
    if (isset($data['female']) && ($pools['male'] || $pools['female'])) {
        // Har doctor ko alag photo; jiske liye photo nahi bachi wo load nahi hota.
        $picked = [];
        foreach ($items as $item) {
            $group = in_array($item['title'], $data['female'], true) ? 'female' : 'male';
            if ($pools[$group]) {
                $item['photo'] = array_shift($pools[$group]);
                $picked[] = $item;
            }
        }
        $items = $picked;
    }

    // Ulte order me, taaki list me JSON wala order dikhe.
    foreach (array_reverse($items) as $i => $item) {
        $id = wp_insert_post([
            'post_type'    => 'gc_item',
            'post_status'  => 'publish',
            'post_title'   => $item['title'],
            'post_content' => $item['content'],
            'post_date'    => wp_date('Y-m-d H:i:s', time() - (count($items) - $i) * 60),
            'meta_input'   => ['_gc_demo' => 1],
        ]);
        wp_set_object_terms($id, gc_demo_term($item['category']), 'gc_category');
        foreach ($item['fields'] as $key => $value) {
            update_post_meta($id, 'gc_' . $key, sanitize_text_field($value));
        }
        gc_demo_image($id, $item['title'], $data['image'], $i, $item['photo'] ?? '');
    }

    // Sample requests, taaki admin me booking list khali na dikhe.
    foreach ($data['requests'] ?? [] as $r) {
        $item = get_posts(['post_type' => 'gc_item', 'title' => $r['item'], 'numberposts' => 1, 'fields' => 'ids']);
        wp_insert_post([
            'post_type'   => 'gc_request',
            'post_status' => 'private',
            'post_title'  => $r['name'],
            'meta_input'  => [
                '_gc_demo'   => 1,
                '_gc_phone'  => $r['phone'],
                '_gc_item'   => $item[0] ?? 0,
                '_gc_date'   => wp_date('Y-m-d', time() + $r['days'] * DAY_IN_SECONDS),
                '_gc_slot'   => $r['slot'],
                '_gc_status' => $r['status'],
            ],
        ]);
    }

    // Pages sirf tab banenge ya bharenge jab wo na hon ya khali hon.
    foreach ($data['pages'] as $page) {
        $existing = get_page_by_path(sanitize_title($page['title']));
        if (!$existing) {
            wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page['title'], 'post_content' => $page['content']]);
        } elseif (trim($existing->post_content) === '') {
            wp_update_post(['ID' => $existing->ID, 'post_content' => $page['content']]);
        }
    }
    update_option('gc_demo_loaded', 1);
}

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=gc_item', 'Demo Data', 'Demo Data', 'manage_options', 'gc-demo', 'gc_demo_screen');
});

function gc_demo_screen()
{
    echo '<div class="wrap"><h1>Demo Data</h1>';
    if (isset($_GET['done'])) {
        echo '<div class="notice notice-success"><p>Ho gaya.</p></div>';
    }
    if (!gc_demo_data()) {
        echo '<p>Is business ki demo file nahi mili ya JSON galat hai.</p></div>';
        return;
    }
    echo '<p><b>Load</b> demo data ko naye sire se bharta hai. <b>Remove</b> sirf demo cheezein hatata hai.</p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    echo '<input type="hidden" name="action" value="gc_demo">';
    wp_nonce_field('gc_demo');
    echo '<button class="button button-primary" name="task" value="load">Load Demo Data</button> ';
    echo '<button class="button" name="task" value="remove">Remove Demo Data</button>';
    echo '</form></div>';
}

add_action('admin_post_gc_demo', function () {
    if (!current_user_can('manage_options')) wp_die('Not allowed');
    check_admin_referer('gc_demo');

    $data = gc_demo_data();
    if (($_POST['task'] ?? '') === 'remove') {
        gc_demo_remove();
    } elseif ($data) {
        gc_demo_load($data);
    }
    wp_safe_redirect(admin_url('edit.php?post_type=gc_item&page=gc-demo&done=1'));
    exit;
});

add_action('wp_body_open', function () {
    if (get_option('gc_demo_loaded')) {
        echo '<p style="margin:0;padding:6px;text-align:center;background:#fff3cd;color:#664d03;font-size:14px">Demo website: All the content and data is not real.</p>';
    }
});
