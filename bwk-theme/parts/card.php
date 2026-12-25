<?php
$config = bwk_config();
$site   = bwk_site();
$terms  = get_the_terms(get_the_ID(), 'gc_category');
?>
<article class="card">
    <a class="card-photo" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large', ['alt' => get_the_title()]); ?></a>
    <div class="card-body">
        <?php if ($terms && !is_wp_error($terms)) : ?>
            <span class="pill"><?php echo esc_html($terms[0]->name); ?></span>
        <?php endif; ?>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <ul class="meta">
            <?php foreach ($config['fields'] ?? [] as $field) :
                $value = bwk_field(get_the_ID(), $field);
                if ($value === '' || !in_array($field['key'], $site['card_fields'] ?? [], true)) continue; ?>
                <li><span><?php echo esc_html($field['label']); ?></span><span><?php echo esc_html($value); ?></span></li>
            <?php endforeach; ?>
        </ul>
        <div class="card-actions">
            <a class="btn small" href="<?php echo esc_url(bwk_book_url(get_the_ID())); ?>"><?php echo esc_html($site['cta'] ?? 'Contact'); ?></a>
            <a class="btn ghost small" href="<?php the_permalink(); ?>">Profile</a>
        </div>
    </div>
</article>
