<?php

if (!class_exists('WC_Conditional_Gateways_Manager')) {

    class WC_Conditional_Gateways_Manager
    {
        /**
         * Structured array for payment gateway visibility rules.
         * Add the gateway IDs (e.g., 'bacs', 'cod', 'stripe', 'paypal') you want to hide in each scenario.
         */
        private $rules = [
            'hide_on_checkout'  => ['bacs'], // Hidden during initial checkout (submission for approval)
            'hide_on_order_pay' => ['cod'],  // Hidden on the "Pay for Order" invoice link (forcing real payment)
        ];

        public function __construct()
        {
            add_filter('woocommerce_available_payment_gateways', [$this, 'filter_payment_gateways']);
        }

        /**
         * Conditionally hide payment gateways based on the checkout endpoint.
         * 
         * @param array $available_gateways
         * @return array
         */
        public function filter_payment_gateways($available_gateways)
        {
            // Do nothing in the WordPress admin backend (unless it's an AJAX request)
            if (is_admin() && !defined('DOING_AJAX')) {
                return $available_gateways;
            }

            // Ensure we are on a checkout page
            if (!is_checkout()) {
                return $available_gateways;
            }

            // SCENARIO B: Customer is on the "Pay for Order" invoice link (Order is approved)
            if (is_wc_endpoint_url('order-pay')) {
                foreach ($this->rules['hide_on_order_pay'] as $gateway_id) {
                    if (isset($available_gateways[$gateway_id])) {
                        unset($available_gateways[$gateway_id]);
                    }
                }
            }
            // SCENARIO A: Customer is on the main checkout page (Submitting for approval)
            else {
                foreach ($this->rules['hide_on_checkout'] as $gateway_id) {
                    if (isset($available_gateways[$gateway_id])) {
                        unset($available_gateways[$gateway_id]);
                    }
                }
            }

            return $available_gateways;
        }
    }

    // Initialize the class
    new WC_Conditional_Gateways_Manager();
}
