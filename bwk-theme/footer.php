</main>
<?php
$site  = bwk_site();
$terms = get_terms(['taxonomy' => 'gc_category', 'hide_empty' => true, 'number' => 6]);
$pages = get_pages(['sort_column' => 'menu_order,post_title']);
?>
<footer class="site-footer">
    <div class="wrap-x">
        <div class="footer-grid">
            <div>
                <h4><?php bloginfo('name'); ?></h4>
                <p><?php echo esc_html($site['about'] ?? ''); ?></p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo esc_url(bwk_items_url()); ?>"><?php echo esc_html(bwk_config()['item']['plural'] ?? 'Items'); ?></a></li>
                    <?php foreach ($pages as $page) : ?>
                        <li><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html($page->post_title); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4><?php echo esc_html(bwk_config()['category']['singular'] ?? 'Categories'); ?></h4>
                <ul>
                    <?php if (!is_wp_error($terms)) foreach ($terms as $term) : ?>
                        <li><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    <li>📍 <?php echo esc_html($site['address'] ?? ''); ?></li>
                    <li>📞 <a href="<?php echo esc_url(bwk_tel()); ?>"><?php echo esc_html($site['phone'] ?? ''); ?></a></li>
                    <li>✉️ <a href="mailto:<?php echo esc_attr($site['email'] ?? ''); ?>"><?php echo esc_html($site['email'] ?? ''); ?></a></li>
                    <li>🕒 <?php echo esc_html($site['hours'] ?? ''); ?></li>
                </ul>
            </div>
        </div>
        <div class="copyright">© <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</div>
    </div>
</footer>
<?php if (bwk_whatsapp_url()) : ?>
    <a class="wa" href="<?php echo esc_url(bwk_whatsapp_url()); ?>" target="_blank" rel="noopener">WhatsApp</a>
<?php endif; ?>
<script>
document.querySelector('.nav-toggle').addEventListener('click', function () {
    this.setAttribute('aria-expanded', document.querySelector('.nav').classList.toggle('open'));
});
</script>
<?php wp_footer(); ?>
</body>
</html>
