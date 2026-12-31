<?php

add_action('wp_enqueue_scripts', function () {
    if (is_singular() && has_shortcode(get_post()->post_content, 'pizza')) {
        wp_enqueue_script('pizza', plugins_url('pizza.js', __FILE__), [], '1.0', ['strategy' => 'defer']);
    }
});
