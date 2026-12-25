<?php
get_header();
$config = bwk_config();
while (have_posts()) : the_post();
    $id    = get_the_ID();
    $terms = get_the_terms($id, 'gc_category');
    $term  = $terms && !is_wp_error($terms) ? $terms[0] : null;
    ?>
    <section class="page-hero"><div class="wrap-x">
        <a href="<?php echo esc_url(bwk_items_url()); ?>">← All <?php echo esc_html($config['item']['plural'] ?? 'Items'); ?></a>
    </div></section>
    <section class="section"><div class="wrap-x profile">
        <div>
            <div class="profile-head">
                <?php the_post_thumbnail('medium_large', ['alt' => get_the_title()]); ?>
                <div>
                    <?php if ($term) : ?><a class="pill" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a><?php endif; ?>
                    <h1><?php the_title(); ?></h1>
                    <p class="hero-actions">
                        <a class="btn accent" href="#book"><?php echo esc_html(bwk_site()['cta'] ?? 'Contact'); ?></a>
                        <a class="btn ghost" href="<?php echo esc_url(bwk_tel()); ?>">Call Now</a>
                    </p>
                </div>
            </div>
            <h2>About</h2>
            <div class="content"><?php the_content(); ?></div>
            <table class="facts">
                <?php foreach ($config['fields'] ?? [] as $field) :
                    $value = bwk_field($id, $field);
                    if ($value === '' || post_password_required()) continue; ?>
                    <tr><th><?php echo esc_html($field['label']); ?></th><td><?php echo esc_html($value); ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
        <aside><?php if (function_exists('gc_booking_form')) gc_booking_form($id); ?></aside>
    </div></section>
    <?php
    if ($term) :
        $related = new WP_Query([
            'post_type' => 'gc_item', 'posts_per_page' => 4, 'post__not_in' => [$id], 'no_found_rows' => true,
            'tax_query' => [['taxonomy' => 'gc_category', 'terms' => $term->term_id]],
        ]);
        if ($related->have_posts()) : ?>
            <section class="section soft"><div class="wrap-x">
                <div class="section-head"><h2>More in <?php echo esc_html($term->name); ?></h2></div>
                <div class="grid"><?php while ($related->have_posts()) : $related->the_post(); get_template_part('parts/card'); endwhile; wp_reset_postdata(); ?></div>
            </div></section>
        <?php endif;
    endif;
endwhile;
get_footer(); ?>
