<?php
if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
    register_rest_route('planeringsverktyget/v1', '/products', [
        'methods'  => 'GET',
        'callback' => function () {
            // TODO: Add all product types 
            $coffins = get_option('my_react_coffins', []);
            $urns    = get_option('my_react_urns', []);
            $flowers = get_option('my_react_flowers', []);
            $ceremony_cards = get_option('my_react_ceremony_cards', []);
            $death_notice = get_option('my_react_death_notice', []);
            return rest_ensure_response([
                'coffins' => array_values(array_map('my_react_sanitize_product', $coffins)),
                'urns'    => array_values(array_map('my_react_sanitize_product', $urns)),
                'flowers' => array_values(array_map('my_react_sanitize_product', $flowers)),
                'ceremonyCards' => array_values(array_map('my_react_sanitize_product', $ceremony_cards)),
                'deathNotices' => array_values(array_map('my_react_sanitize_product', $death_notice)),
            ]);
        },
        'permission_callback' => '__return_true',
    ]);
});

function my_react_sanitize_product($item)
{
    return [
        'name'        => isset($item['name']) ? sanitize_text_field($item['name']) : '',
        'price'       => isset($item['price']) ? floatval($item['price']) : 0,
        'description' => isset($item['description']) ? sanitize_text_field($item['description']) : '',
        'imageUrl'    => isset($item['imageUrl']) ? esc_url_raw($item['imageUrl']) : '',
    ];
}
