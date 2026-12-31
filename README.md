# WordPress Shortcodes with Examples 🧩

![WordPress Shortcodes with Examples](cover.png)

> Create WordPress shortcodes: attributes, content between tags, nesting, escaping, loading styles only when needed, and when to use a block.

📖 Read on the blog: [blog.zimin.dev/wordpress-shortcode-create-attributes-examples](https://blog.zimin.dev/wordpress-shortcode-create-attributes-examples/)

▶️ Live demo: [zimindev.github.io/blog-wordpress-shortcodes](https://zimindev.github.io/blog-wordpress-shortcodes/)

Hi, friends! A shortcode is a word in square brackets that turns into something interesting: `[pizza id="1"]` becomes a card with a price. It works in posts, in widgets, in Elementor and in any old theme. The demo shows ready cards; change the attributes and look.

```php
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
```

## The simplest one

```php
add_shortcode('year', fn () => date_i18n('Y'));
```

In the footer: `© [year] Pizza Vince`, and you will never fix the year by hand again.

## The main rule: return

```php
add_shortcode('bad', function () {
    echo 'Hello';            // ❌ will jump to the top of the page
});
add_shortcode('good', function () {
    return 'Hello';          // ✅
});
```

If you have a lot of HTML, catch it with `ob_start()` and `ob_get_clean()`, as in the demo.

## Attributes

- `shortcode_atts()` gives default values and throws away unknown attributes.
- All names arrive in **small** letters: `[pizza buttonText="…"]` will be `buttontext`.
- All values are strings, and anybody with the right to write posts can put anything there. Clean and escape them.
- A flag: `[pizza hot]` arrives as `$atts[0] === 'hot'`.

## Two forms

```html
[pizza id="1"]
[pizza id="1"]some text[/pizza]
```

Do not mix both forms of one shortcode in one text: WordPress will take everything from the first `[pizza id="1"]` up to someone else's `[/pizza]`. Close the short form too, as in the demo: `[pizza id="1" /]`.

A shortcode in a shortcode works only if you call `do_shortcode($content)`.

## In a template

```php
echo do_shortcode('[pizza id="1"]');
```

If it is your own shortcode, it is simpler to call its function.

## Does it exist on the page

```php
add_action('wp_enqueue_scripts', function () {
    if (is_singular() && has_shortcode(get_post()->post_content, 'pizza')) {
        wp_enqueue_script('pizza', plugins_url('pizza.js', __FILE__), [], '1.0', ['strategy' => 'defer']);
    }
});
```

It will not see a shortcode in a widget or in Elementor. A more reliable way is to call `wp_enqueue_style()` inside the shortcode.

## The shortcode is shown as text

- The plugin is switched off: visitors see `[pizza id="1"]`. Before removing a plugin look for its shortcodes in the texts.
- Curly quotes were copied from a document: `[pizza id=”1”]`.
- The field simply does not run shortcodes: use `do_shortcode()` in the template.

```bash
wp db search '\[pizza' wp_posts --regex --stats
```

## Shortcode or block

For a client in the new editor a block is better: they see the result at once and choose from fields. A shortcode is better for a small thing inside a sentence, for Elementor and for old sites. You can keep both and use one function to print them.

Read more: [Shortcodes in the Plugin Handbook](https://developer.wordpress.org/plugins/shortcodes/).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real WordPress in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-wordpress-playground](https://github.com/zimindev/blog-wordpress-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-the-simplest-one.php](examples/02-the-simplest-one.php)
- [03-the-main-rule-return.php](examples/03-the-main-rule-return.php)
- [04-two-forms.html](examples/04-two-forms.html)
- [05-in-a-template.php](examples/05-in-a-template.php)
- [06-does-it-exist-on-the-page.php](examples/06-does-it-exist-on-the-page.php)
- [07-the-shortcode-is-shown-as-text.sh](examples/07-the-shortcode-is-shown-as-text.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
