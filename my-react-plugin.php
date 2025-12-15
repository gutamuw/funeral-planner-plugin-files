<?php

/**
 * Plugin Name: My React Plugin
 */

if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';
require_once plugin_dir_path(__FILE__) . 'includes/rest-products.php';
require_once plugin_dir_path(__FILE__) . 'includes/rest-form-submit.php';

// Shortcode som mountar React - kortkoden blir = [my_react_app] 
add_shortcode('my_react_app', function () {
    return '<div id="my-react-root"></div>';
});

// Enqueue via Vite manifest
add_action('wp_enqueue_scripts', function () {
    $manifest_path = plugin_dir_path(__FILE__) . 'dist/.vite/manifest.json';

    if (!file_exists($manifest_path)) return;

    $manifest = json_decode(file_get_contents($manifest_path), true);

    // Matcha exakt din entry-fil
    $entry_key = 'src/main.tsx';

    if (!isset($manifest[$entry_key])) return;

    $entry = $manifest[$entry_key];

    // Ladda JS
    wp_enqueue_script(
        'my-react-js',
        plugin_dir_url(__FILE__) . 'dist/' . $entry['file'],
        [],
        null,
        true
    );

    // Ladda CSS
    if (!empty($entry['css'])) {
        wp_enqueue_style(
            'my-react-css',
            plugin_dir_url(__FILE__) . 'dist/' . $entry['css'][0],
            [],
            null
        );
    }
});
