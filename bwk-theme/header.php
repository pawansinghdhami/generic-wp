<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
$site  = bwk_site();
$links = [['Home', home_url('/'), is_front_page()]];
$links[] = [bwk_config()['item']['plural'] ?? 'Items', bwk_items_url(), is_post_type_archive('gc_item') || is_singular('gc_item') || is_tax('gc_category')];
foreach (['about-us', 'contact-us'] as $slug) {
    $page = get_page_by_path($slug);
    if ($page && $page->post_status === 'publish') $links[] = [$page->post_title, get_permalink($page), is_page($slug)];
}
?>
<div class="topbar">
    <div class="wrap-x">
        <span class="hide-sm">📍 <?php echo esc_html($site['address'] ?? ''); ?></span>
        <span class="hide-sm">🕒 <?php echo esc_html($site['hours'] ?? ''); ?></span>
        <a href="<?php echo esc_url(bwk_tel()); ?>">📞 <?php echo esc_html($site['phone'] ?? ''); ?></a>
    </div>
</div>
<header class="site-header">
    <div class="wrap-x">
        <?php $logo = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'medium'); ?>
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <?php if ($logo) : ?>
                <img src="<?php echo esc_url($logo[0]); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            <?php else : ?>
                <span><?php echo esc_html(mb_substr(get_bloginfo('name'), 0, 1)); ?></span>
            <?php endif; ?>
            <?php if (!$logo || $logo[1] < $logo[2] * 1.8) bloginfo('name'); // chaude logo me naam pehle se hota hai ?>
        </a>
        <button class="nav-toggle" aria-label="Menu" aria-expanded="false">☰</button>
        <nav class="nav">
            <?php foreach ($links as [$text, $url, $active]) : ?>
                <a href="<?php echo esc_url($url); ?>" class="<?php echo $active ? 'active' : ''; ?>"><?php echo esc_html($text); ?></a>
            <?php endforeach; ?>
            <a class="btn accent small" href="<?php echo esc_url(bwk_book_url()); ?>"><?php echo esc_html($site['cta'] ?? 'Contact Us'); ?></a>
        </nav>
    </div>
</header>
<main>
