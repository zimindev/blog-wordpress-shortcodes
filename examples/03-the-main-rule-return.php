<?php

add_shortcode('bad', function () {
    echo 'Hello';            // ❌ will jump to the top of the page
});
add_shortcode('good', function () {
    return 'Hello';          // ✅
});
