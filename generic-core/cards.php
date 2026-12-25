<?php

defined('ABSPATH') || exit;

add_action('init', function (){
    register_block_bindings_source('gc/fields', [
        'label'                 => 'Item Fields',
        'uses_context'          => ['postId'],
        'get_value_callback'    => function ($args, $block) {
            $c  = gc_config();
            $id = $block->context['postId'] ?? 0;
            if (!$c || !$id || post_password_required($id)) return '';

            $lines = [];
            foreach ($c['fields'] as $f) {
                $value = get_post_meta($id, 'gc_' . $f['key'], true);
                if($value !== '') {
                    $lines[] = '<strong>' . esc_html($f['label']) . ':</strong> ' .esc_html($value);
                }
            }
            return implode('<br>', $lines);
        },
    ]);
});