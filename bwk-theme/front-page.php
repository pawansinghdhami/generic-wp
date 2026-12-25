<?php
get_header();
$config = bwk_config();
$site   = bwk_site();
$hero   = $site['hero'] ?? [];
$app    = defined('GC_APP') ? GC_APP : 'doctor';
$image  = '';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
    if (is_readable(WP_PLUGIN_DIR . "/generic-core/demo/images/$app-hero.$ext")) {
        $image = plugins_url("generic-core/demo/images/$app-hero.$ext");
        break;
    }
}
$plural = $config['item']['plural'] ?? 'Items';
$terms  = get_terms(['taxonomy' => 'gc_category', 'hide_empty' => true]);
$items  = new WP_Query(['post_type' => 'gc_item', 'posts_per_page' => 8, 'no_found_rows' => true]);
?>
<section class="hero">
    <div class="wrap-x">
        <div>
            <span class="badge"><?php echo esc_html($hero['badge'] ?? ''); ?></span>
            <h1><?php echo esc_html($hero['title'] ?? get_bloginfo('name')); ?></h1>
            <p class="lead"><?php echo esc_html($hero['text'] ?? get_bloginfo('description')); ?></p>
            <div class="hero-actions">
                <a class="btn accent" href="#book"><?php echo esc_html($site['cta'] ?? 'Contact Us'); ?></a>
                <a class="btn ghost" href="<?php echo esc_url(bwk_items_url()); ?>">View All <?php echo esc_html($plural); ?></a>
            </div>
            <?php bwk_search_form(); ?>
        </div>
        <?php if ($image) : ?>
            <img class="hero-img" src="<?php echo esc_url($image); ?>" alt="<?php bloginfo('name'); ?>">
        <?php else : ?>
            <div class="hero-card">
                <h3><?php bloginfo('name'); ?></h3>
                <div class="info-row"><span class="icon">🕒</span><div><strong>Opening Hours</strong><br><?php echo esc_html($site['hours'] ?? ''); ?></div></div>
                <div class="info-row"><span class="icon">📞</span><div><strong>Call Us</strong><br><a href="<?php echo esc_url(bwk_tel()); ?>"><?php echo esc_html($site['phone'] ?? ''); ?></a></div></div>
                <div class="info-row"><span class="icon">📍</span><div><strong>Visit Us</strong><br><?php echo esc_html($site['address'] ?? ''); ?></div></div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (!empty($site['stats'])) : ?>
<section class="stats"><div class="wrap-x">
    <?php foreach ($site['stats'] as $stat) : ?>
        <div><b><?php echo esc_html(str_replace('{count}', wp_count_posts('gc_item')->publish ?? 0, $stat[0])); ?></b><?php echo esc_html($stat[1]); ?></div>
    <?php endforeach; ?>
</div></section>
<?php endif; ?>

<?php if ($terms && !is_wp_error($terms)) : ?>
<section class="section" id="categories"><div class="wrap-x">
    <?php bwk_head('categories'); ?>
    <div class="grid">
        <?php foreach ($terms as $term) : ?>
            <a class="tile cat-tile" href="<?php echo esc_url(get_term_link($term)); ?>">
                <span class="icon"><?php echo esc_html($site['icons'][$term->name] ?? mb_substr($term->name, 0, 1)); ?></span>
                <span><strong><?php echo esc_html($term->name); ?></strong><?php echo (int) $term->count . ' ' . esc_html($plural); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div></section>
<?php endif; ?>

<?php if ($items->have_posts()) : ?>
<section class="section soft"><div class="wrap-x">
    <?php bwk_head('items'); ?>
    <div class="grid">
        <?php while ($items->have_posts()) : $items->the_post(); get_template_part('parts/card'); endwhile; wp_reset_postdata(); ?>
    </div>
    <p style="text-align:center;margin-top:36px"><a class="btn" href="<?php echo esc_url(bwk_items_url()); ?>">View All <?php echo esc_html($plural); ?></a></p>
</div></section>
<?php endif; ?>

<?php if (!empty($site['features'])) : ?>
<section class="section"><div class="wrap-x">
    <?php bwk_head('features'); ?>
    <div class="grid">
        <?php foreach ($site['features'] as $f) : ?>
            <div class="tile"><span class="icon"><?php echo esc_html($f[0]); ?></span><h3 style="margin-top:14px"><?php echo esc_html($f[1]); ?></h3><p><?php echo esc_html($f[2]); ?></p></div>
        <?php endforeach; ?>
    </div>
</div></section>
<?php endif; ?>

<?php if (!empty($site['steps'])) : ?>
<section class="section soft"><div class="wrap-x">
    <?php bwk_head('steps'); ?>
    <div class="grid">
        <?php foreach ($site['steps'] as $i => $step) : ?>
            <div class="tile"><span class="step-no"><?php echo (int) $i + 1; ?></span><h3><?php echo esc_html($step[0]); ?></h3><p><?php echo esc_html($step[1]); ?></p></div>
        <?php endforeach; ?>
    </div>
</div></section>
<?php endif; ?>

<?php if (!empty($site['testimonials'])) : ?>
<section class="section"><div class="wrap-x">
    <?php bwk_head('testimonials'); ?>
    <div class="grid">
        <?php foreach ($site['testimonials'] as $t) : ?>
            <blockquote class="tile quote" style="margin:0">“<?php echo esc_html($t[0]); ?>”<cite><?php echo esc_html($t[1]); ?></cite></blockquote>
        <?php endforeach; ?>
    </div>
</div></section>
<?php endif; ?>

<?php if (!empty($site['faq'])) : ?>
<section class="section soft"><div class="wrap-x">
    <?php bwk_head('faq'); ?>
    <div class="faq">
        <?php foreach ($site['faq'] as $q) : ?>
            <details><summary><?php echo esc_html($q[0]); ?></summary><p><?php echo esc_html($q[1]); ?></p></details>
        <?php endforeach; ?>
    </div>
</div></section>
<?php endif; ?>

<?php if (function_exists('gc_booking_form')) : ?>
<section class="section cta"><div class="wrap-x">
    <div>
        <h2><?php echo esc_html($site['booking']['title'] ?? 'Get in touch'); ?></h2>
        <p>Share your details and our team will call you back.</p>
        <p>📞 <a href="<?php echo esc_url(bwk_tel()); ?>"><?php echo esc_html($site['phone'] ?? ''); ?></a></p>
    </div>
    <?php gc_booking_form(); ?>
</div></section>
<?php endif; ?>
<?php get_footer(); ?>
