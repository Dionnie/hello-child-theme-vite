<?php

/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0');

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles()
{

    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        [
            'hello-elementor-theme-style',
        ],
        HELLO_ELEMENTOR_CHILD_VERSION
    );
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20);



define('GWF_THEME_PATH', get_stylesheet_directory());
define('GWF_THEME_URL', get_stylesheet_directory_uri());
define('GWF_THEME_SLUG', 'gift-paws-theme');
define('GWF_THEME_VERSION', '1.0.0');

if (!defined('GWF_THEME_DEV_MODE')) {
    define('GWF_THEME_DEV_MODE', file_exists(GWF_THEME_PATH . '/public/hot'));
}


require_once get_stylesheet_directory() . '/includes/GWF_Vite_Bridge.php';
require_once get_stylesheet_directory() . '/includes/GWF_Asset_Manager.php';
require_once get_stylesheet_directory() . '/includes/GWF_Meta_Description.php';
require_once get_stylesheet_directory() . '/includes/GWF_Performance_Optimizer.php';
$theme = new GWF_Asset_Manager();
$theme->run();

$meta_description = new GWF_Meta_Description();
$meta_description->run();

$performance_optimizer = new GWF_Performance_Optimizer();
$performance_optimizer->run();


// Output minus button before quantity input
add_action('woocommerce_before_quantity_input_field', function () {
    echo '<button type="button" class="qty-set qty-minus">-</button>';
});

// Output plus button after quantity input
add_action('woocommerce_after_quantity_input_field', function () {
    echo '<button type="button" class="qty-set qty-plus">+</button>';
});

// https://stackoverflow.com/questions/62893614/move-coupon-form-before-subtotal-in-woocommerce-checkout
remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10);
add_action('woocommerce_review_order_after_cart_contents', 'woocommerce_checkout_coupon_form_custom');
function woocommerce_checkout_coupon_form_custom()
{
    echo '<tr class="coupon-form"><td colspan="2">';

    wc_get_template(
        'checkout/form-coupon.php',
        array(
            'checkout' => WC()->checkout(),
        )
    );
    echo '</tr></td>';
}


// Disable block-based cart
add_filter('woocommerce_blocks_enable_cart', '__return_false');
