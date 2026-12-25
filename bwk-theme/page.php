<?php
get_header();
while (have_posts()) : the_post(); ?>
    <section class="page-hero"><div class="wrap-x"><h1><?php the_title(); ?></h1></div></section>
    <?php if (is_page('contact-us') && function_exists('gc_booking_form')) : ?>
        <section class="section"><div class="wrap-x profile">
            <div class="content">
                <?php the_content(); ?>
                <?php $site = bwk_site(); ?>
                <div class="info-row"><span class="icon">📍</span><div><?php echo esc_html($site['address'] ?? ''); ?></div></div>
                <div class="info-row"><span class="icon">📞</span><div><a href="<?php echo esc_url(bwk_tel()); ?>"><?php echo esc_html($site['phone'] ?? ''); ?></a></div></div>
                <div class="info-row"><span class="icon">✉️</span><div><?php echo esc_html($site['email'] ?? ''); ?></div></div>
                <div class="info-row"><span class="icon">🕒</span><div><?php echo esc_html($site['hours'] ?? ''); ?></div></div>
            </div>
            <aside><?php gc_booking_form(); ?></aside>
        </div></section>
    <?php else : ?>
        <section class="section"><div class="wrap-x content"><?php the_content(); ?></div></section>
    <?php endif;
endwhile;
get_footer(); ?>
