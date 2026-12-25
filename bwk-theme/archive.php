<?php
get_header();
$config = bwk_config();
$terms  = get_terms(['taxonomy' => 'gc_category', 'hide_empty' => true]);
$spec   = isset($_GET['spec']) ? sanitize_title(wp_unslash($_GET['spec'])) : '';
$current = is_tax('gc_category') ? get_queried_object()->slug : $spec;
?>
<section class="page-hero"><div class="wrap-x">
    <h1><?php echo esc_html(is_tax('gc_category') ? single_term_title('', false) : 'Our ' . ($config['item']['plural'] ?? 'Items')); ?></h1>
    <?php bwk_search_form(); ?>
</div></section>
<section class="section"><div class="wrap-x">
    <?php if ($terms && !is_wp_error($terms)) : ?>
        <div class="chips">
            <a href="<?php echo esc_url(bwk_items_url()); ?>" class="<?php echo $current ? '' : 'active'; ?>">All</a>
            <?php foreach ($terms as $term) : ?>
                <a href="<?php echo esc_url(get_term_link($term)); ?>" class="<?php echo $current === $term->slug ? 'active' : ''; ?>"><?php echo esc_html($term->name); ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if (have_posts()) : ?>
        <div class="grid">
            <?php while (have_posts()) : the_post(); get_template_part('parts/card'); endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p>Nothing matched your search. <a href="<?php echo esc_url(bwk_items_url()); ?>">View all</a></p>
    <?php endif; ?>
</div></section>
<?php get_footer(); ?>
