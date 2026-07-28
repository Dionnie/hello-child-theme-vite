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


/**
 * @snippet       Print List of Category IDs @ Product Categories Admin
 * @how-to        businessbloomer.com/woocommerce-customization
 * @author        Rodolfo Melogli, Business Bloomer
 * @compatible    WooCommerce 8
 * @community     https://businessbloomer.com/club/
 */

add_action('product_cat_pre_add_form', 'bbloomer_list_all_product_cat_ids', 5);

function bbloomer_list_all_product_cat_ids()
{
    $ids = '';
    $categories = get_categories(array('taxonomy' => 'product_cat', 'fields' => 'ids'));
    echo 'Category IDs: ' . implode(', ', $categories);
}


add_filter('woocommerce_product_subcategories_args', 'force_restaurant_subcategories_on_shop');
function force_restaurant_subcategories_on_shop($args)
{
    // Only apply this to the main shop page
    if (is_shop() && ! is_product_category()) {

        // Find the ID of your 'restaurant' category (ensure the slug matches)
        $restaurant_term = get_term_by('slug', 'restaurant', 'product_cat');

        if ($restaurant_term) {
            // Force the shop page to look for children of 'Restaurant' instead of top-level categories
            $args['parent'] = $restaurant_term->term_id;
        }
    }
    return $args;
}


add_action('template_redirect', 'custom_cart_js_script');
function custom_cart_js_script()
{
    if (! is_cart()) return;
    wc_enqueue_js("var timeout; 
    $(document.body).on('change input', 'input.qty', function(){
        if ( timeout !== undefined ) clearTimeout( timeout );
        timeout = setTimeout(function() {
            $('[name=update_cart]').trigger('click'); // trigger cart update
        }, 300 );
    });");
}


add_filter('woocommerce_checkout_fields', 'simplify_woocommerce_checkout_billing');

function simplify_woocommerce_checkout_billing($fields)
{

    // Remove the physical address fields
    unset($fields['billing']['billing_company']);
    unset($fields['billing']['billing_country']);
    unset($fields['billing']['billing_address_1']);
    unset($fields['billing']['billing_address_2']);
    unset($fields['billing']['billing_city']); // This is the "Suburb" field
    unset($fields['billing']['billing_state']);
    unset($fields['billing']['billing_postcode']);

    // Make the phone number field mandatory
    $fields['billing']['billing_phone']['required'] = true;


    return $fields;
}
