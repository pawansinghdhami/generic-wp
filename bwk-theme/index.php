<?php get_header(); ?>
<section class="page-hero"><div class="wrap-x"><h1><?php echo esc_html(is_404() ? 'Page not found' : get_bloginfo('name')); ?></h1></div></section>
<section class="section"><div class="wrap-x content">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
    <?php endwhile; else : ?>
        <p>Nothing here. <a href="<?php echo esc_url(home_url('/')); ?>">Go to home</a></p>
    <?php endif; ?>
</div></section>
<?php get_footer(); ?>
