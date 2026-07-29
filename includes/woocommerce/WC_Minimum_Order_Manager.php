<?php

if (!class_exists('WC_Minimum_Order_Manager')) {

    class WC_Minimum_Order_Manager
    {
        public function __construct()
        {
            // 1. Block order processing on Checkout and warn on Cart
            add_action('woocommerce_checkout_process', [$this, 'enforce_minimum_order_amount']);
            add_action('woocommerce_before_cart', [$this, 'enforce_minimum_order_amount']);

            // 2. Elegant Checkout Page Restriction: Hide payment gate if below minimum
            add_filter('woocommerce_data_to_wrap_checkout', [$this, 'restrict_checkout_view_if_below_minimum']);

            // 3. Register the setting in WooCommerce > Settings > General
            add_filter('woocommerce_get_settings_general', [$this, 'add_minimum_order_setting'], 10, 2);
        }

        /**
         * Helper: Retrieve the dynamic minimum amount from WooCommerce settings.
         */
        private function get_minimum_amount()
        {
            // Fetch the saved option, default to 0 if not set, and cast to float
            return (float) get_option('wc_minimum_order_amount', '0');
        }

        /**
         * 1. Block order processing on Checkout and warn on Cart
         */
        public function enforce_minimum_order_amount()
        {
            if (is_admin() && !defined('DOING_AJAX')) {
                return;
            }

            if (!isset(WC()->cart)) {
                return;
            }

            $minimum_amount = $this->get_minimum_amount();

            // Skip enforcement if the admin set the minimum to 0 (disabled)
            if ($minimum_amount <= 0) {
                return;
            }

            $cart_tot = WC()->cart->subtotal;

            if ($cart_tot < $minimum_amount) {
                $message = sprintf(
                    __('A minimum order amount of %s is required to check out. Your current order total is %s.', 'woocommerce'),
                    wc_price($minimum_amount),
                    wc_price($cart_tot)
                );

                if (is_cart()) {
                    wc_print_notice($message, 'error');
                } else if (is_checkout()) {
                    wc_add_notice($message, 'error');
                }
            }
        }

        /**
         * 2. Elegant Checkout Page Restriction: Hide payment gate if below minimum
         */
        public function restrict_checkout_view_if_below_minimum($data)
        {
            if (!isset(WC()->cart)) {
                return $data;
            }

            $minimum_amount = $this->get_minimum_amount();

            if ($minimum_amount <= 0) {
                return $data;
            }

            $cart_tot = WC()->cart->subtotal;

            if ($cart_tot < $minimum_amount) {
                // This removes the checkout fields structure, forcing the user to look at the error notice
                remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20);
            }

            // Filters must return the passed data
            return $data;
        }

        /**
         * 3. Add the field to the WooCommerce General Settings tab
         */
        public function add_minimum_order_setting($settings, $current_section)
        {
            // Only add this to the main "General" section (not its sub-sections)
            if ($current_section === '') {

                $settings[] = [
                    'title' => __('Minimum Order Requirements', 'woocommerce'),
                    'type'  => 'title',
                    'desc'  => __('Set a minimum subtotal required for customers to complete a checkout.', 'woocommerce'),
                    'id'    => 'wc_minimum_order_options'
                ];

                $settings[] = [
                    'title'             => __('Minimum Amount', 'woocommerce'),
                    'desc'              => __('Enter the minimum required order amount. Leave as 0 to disable.', 'woocommerce'),
                    'id'                => 'wc_minimum_order_amount',
                    'type'              => 'number',
                    'custom_attributes' => [
                        'step' => '0.01', // Allows decimals for currencies
                        'min'  => '0'
                    ],
                    'default'           => '0',
                    'css'               => 'width: 100px;',
                    'desc_tip'          => true,
                ];

                $settings[] = [
                    'type' => 'sectionend',
                    'id'   => 'wc_minimum_order_options'
                ];
            }

            return $settings;
        }
    }

    // Initialize the class
    new WC_Minimum_Order_Manager();
}
