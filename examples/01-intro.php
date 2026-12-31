<?php
// [pizza id="1" button="Order"]
add_shortcode('pizza', function ($atts, $content = '') {
    $a = shortcode_atts([
        'id' => 0,
        'button' => 'Order',
        'color' => '#b3261e',
    ], $atts, 'pizza');

    $post = get_post((int) $a['id']);
    if (!$post || $post->post_status !== 'publish') {
        return '';                                    // nothing is better than an error
    }
    wp_enqueue_style('pizza-card');                   // only on pages with a card

    ob_start(); ?>
    <div class="pizza-card" style="--c: <?php echo esc_attr(sanitize_hex_color($a['color'])); ?>">
      <strong><?php echo esc_html(get_the_title($post)); ?></strong>
      <span><?php echo (int) get_post_meta($post->ID, 'price', true); ?> ₴</span>
      <?php echo $content ? '<em>' . wp_kses_post(do_shortcode($content)) . '</em>' : ''; ?>
      <a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html($a['button']); ?></a>
    </div>
    <?php
    return ob_get_clean();                            // return, do not print
});

add_shortcode('hot', fn () => '🌶️');

add_action('wp_enqueue_scripts', function () {
    wp_register_style('pizza-card', false);
    wp_add_inline_style('pizza-card', '
        .pizza-card { display: flex; gap: 14px; align-items: center; padding: 14px 18px; margin: 12px 0;
            border: 2px solid var(--c); border-radius: 14px; }
        .pizza-card em { flex: 1; } .pizza-card strong { min-width: 110px; }
        .pizza-card a { margin-left: auto; padding: 8px 16px; color: #fff; background: var(--c); border-radius: 9px; text-decoration: none; }');
});

demo(function () {
    wp_insert_post(['post_type' => 'page', 'post_title' => 'Today', 'post_name' => 'today', 'post_status' => 'publish',
        'post_content' => '
[pizza id="1" /]

[pizza id="4" color="#d9480f"]Hot! [hot /][hot /][/pizza]

[pizza id="3" color="#2b8a3e" button="Try it" /]

[pizza id="999" /]']);

    echo visit('/today/');
});
