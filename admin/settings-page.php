<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_menu_page(
        'Plannera begravning',
        'Plannera begravning',
        'manage_options',
        'my-react-products',
        'my_react_render_products_page',
        'dashicons-clipboard',
        60
    );
});

add_action('admin_init', function () {
    register_setting('my_react_products', 'my_react_coffins', [
        'default'           => [],
        'type'              => 'array',
        'sanitize_callback' => 'my_react_sanitize_products',
    ]);
    register_setting('my_react_products', 'my_react_urns', [
        'default'           => [],
        'type'              => 'array',
        'sanitize_callback' => 'my_react_sanitize_products',
    ]);
    register_setting('my_react_products', 'my_react_flowers', [
        'default'           => [],
        'type'              => 'array',
        'sanitize_callback' => 'my_react_sanitize_products',
    ]);
    register_setting('my_react_products', 'my_react_ceremony_cards', [
        'default'           => [],
        'type'              => 'array',
        'sanitize_callback' => 'my_react_sanitize_products',
    ]);
    register_setting('my_react_products', 'my_react_death_notice', [
        'default'           => [],
        'type'              => 'array',
        'sanitize_callback' => 'my_react_sanitize_products',
    ]);
});

// Enqueue admin CSS/JS only on this page
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'toplevel_page_my-react-products') return;
    wp_enqueue_style(
        'my-react-products-admin',
        plugin_dir_url(__FILE__) . 'settings-page.css',
        [],
        null
    );
    wp_enqueue_script(
        'my-react-products-admin',
        plugin_dir_url(__FILE__) . 'settings-page.js',
        [],
        null,
        true
    );
});

function my_react_render_products_page()
{
    // Enable WP media modal on this page
    wp_enqueue_media();

    // Arrayer med produkter från wp 
    $coffins = my_react_get_option_array('my_react_coffins');
    $urns    = my_react_get_option_array('my_react_urns');
    $flowers = my_react_get_option_array('my_react_flowers');
    $ceremony_cards = my_react_get_option_array('my_react_ceremony_cards');
    $death_notice = my_react_get_option_array('my_react_death_notice');
?>
    <div class="wrap">
        <h1>Produkter</h1>
        <form method="post" action="options.php">
            <?php settings_fields('my_react_products'); ?>


            <div class="mrp-category">
                <div class="mrp-category-header" tabindex="0" aria-expanded="false">
                    Kistor
                    <span class="mrp-accordion-arrow"></span>
                </div>
                <div class="mrp-category-content" style="display:none;">
                    <?php my_react_repeater('my_react_coffins', $coffins); ?>
                </div>
            </div>

            <div class="mrp-category">
                <div class="mrp-category-header" tabindex="0" aria-expanded="false">
                    Urnor
                    <span class="mrp-accordion-arrow"></span>
                </div>
                <div class="mrp-category-content" style="display:none;">
                    <?php my_react_repeater('my_react_urns', $urns); ?>
                </div>
            </div>

            <div class="mrp-category">
                <div class="mrp-category-header" tabindex="0" aria-expanded="false">
                    Blommor
                    <span class="mrp-accordion-arrow"></span>
                </div>
                <div class="mrp-category-content" style="display:none;">
                    <?php my_react_repeater('my_react_flowers', $flowers); ?>
                </div>
            </div>

            <div class="mrp-category">
                <div class="mrp-category-header" tabindex="0" aria-expanded="false">
                    Ceremonikort
                    <span class="mrp-accordion-arrow"></span>
                </div>
                <div class="mrp-category-content" style="display:none;">
                    <?php my_react_repeater('my_react_ceremony_cards', $ceremony_cards); ?>
                </div>
            </div>

            <div class="mrp-category">
                <div class="mrp-category-header" tabindex="0" aria-expanded="false">
                    Dödsannons
                    <span class="mrp-accordion-arrow"></span>
                </div>
                <div class="mrp-category-content" style="display:none;">
                    <?php my_react_repeater('my_react_death_notice', $death_notice); ?>
                </div>
            </div>

            <?php submit_button(); ?>
        </form>
    </div>
<?php
}

function my_react_repeater(string $option_name, array $items): void
{
    $list_id = $option_name . '_list';
?>

    <div id="<?php echo esc_attr($list_id); ?>" data-template="<?php echo esc_attr(my_react_row_template($option_name)); ?>">
        <?php foreach ($items as $index => $item): ?>
            <?php echo my_react_row_html($option_name, $index, $item); ?>
        <?php endforeach; ?>
    </div>
    <p><a href="#" class="button" data-add-row="<?php echo esc_attr($list_id); ?>">Lägg till rad</a></p>
<?php
}

function my_react_row_template(string $option_name): string
{
    return my_react_row_html($option_name, '__INDEX__', [
        'name'        => '',
        'price'       => '',
        'description' => '',
        'imageUrl'    => '',
    ]);
}

function my_react_row_html(string $option_name, $index, array $item): string
{
    $name     = esc_attr($item['name'] ?? '');
    $price    = esc_attr($item['price'] ?? '');
    $desc     = esc_attr($item['description'] ?? '');
    $img      = esc_attr($item['imageUrl'] ?? '');
    $input_id = esc_attr($option_name . '_' . $index . '_image');

    ob_start(); ?>
    <?php $is_template = ($index === '__INDEX__'); ?>
    <div class="mrp-product">
        <div class="mrp-product-header" tabindex="0" aria-expanded="<?php echo $is_template ? 'true' : 'false'; ?>">
            <span class="mrp-product-title"><?php echo esc_html($name); ?></span>
            <span class="mrp-product-price"><?php echo esc_html($price . ' kr'); ?></span>
            <span class="mrp-product-thumb">
                <?php if ($img): ?>
                    <img src="<?php echo $img; ?>" alt="" />
                <?php endif; ?>
            </span>
            <span class="mrp-accordion-arrow"></span>
        </div>
        <div class="mrp-product-content" style="display:<?php echo $is_template ? 'block' : 'none'; ?>;">
            <div class="mrp-row">
                <label>
                    Namn
                    <input name="<?php echo esc_attr($option_name); ?>[<?php echo esc_attr($index); ?>][name]" value="<?php echo $name; ?>" placeholder="Namn" />
                </label>
                <label>
                    Pris (nummer)
                    <input name="<?php echo esc_attr($option_name); ?>[<?php echo esc_attr($index); ?>][price]" value="<?php echo $price; ?>" placeholder="Pris (nummer)" />
                </label>
                <label>
                    Beskrivning
                    <input name="<?php echo esc_attr($option_name); ?>[<?php echo esc_attr($index); ?>][description]" value="<?php echo $desc; ?>" placeholder="Beskrivning" />
                </label>
                <div class="mrp-img-wrap">
                    <input type="hidden" id="<?php echo $input_id; ?>" name="<?php echo esc_attr($option_name); ?>[<?php echo esc_attr($index); ?>][imageUrl]" value="<?php echo $img; ?>" />
                    <div class="mrp-img-preview" data-preview="<?php echo $input_id; ?>">
                        <?php if ($img): ?>
                            <img src="<?php echo $img; ?>" alt="Bild" />
                        <?php else: ?>
                            <div class="mrp-img-placeholder">Ingen bild vald</div>
                        <?php endif; ?>
                    </div>
                    <div class="mrp-img-actions">
                        <a href="#" class="button button-secondary mrp-media" data-target="<?php echo $input_id; ?>">Välj bild</a>
                        <a href="#" class="button button-secondary mrp-media-clear" data-target="<?php echo $input_id; ?>">Rensa</a>
                    </div>
                </div>
                <a href="#" class="remove-row remove">Ta bort</a>
            </div>
        </div>
    </div>
<?php
    return trim(preg_replace('/\s+/', ' ', ob_get_clean()));
}

// Helpers
function my_react_get_option_array(string $key): array
{
    $val = get_option($key, []);
    return is_array($val) ? $val : [];
}

function my_react_sanitize_products($value): array
{
    if (!is_array($value)) return [];
    $clean = [];
    foreach ($value as $item) {
        $clean[] = [
            'name'        => isset($item['name']) ? sanitize_text_field($item['name']) : '',
            'price'       => isset($item['price']) ? sanitize_text_field($item['price']) : '',
            'description' => isset($item['description']) ? sanitize_text_field($item['description']) : '',
            'imageUrl'    => isset($item['imageUrl']) ? esc_url_raw($item['imageUrl']) : '',
        ];
    }
    return $clean;
}
