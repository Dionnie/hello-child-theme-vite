<?php

if (!class_exists('WC_Checkout_Fields_Manager')) {

    class WC_Checkout_Fields_Manager
    {
        /**
         * Structured array for checkout field rules.
         * You can easily add or remove field keys here.
         */
        private $rules = [
            'remove_billing_fields' => [
                'billing_company',
                'billing_country',
                'billing_address_1',
                'billing_address_2',
                'billing_city',      // This is the "Suburb" field
                'billing_state',
                'billing_postcode',
            ],
            'require_billing_fields' => [
                'billing_phone',
            ],
        ];

        public function __construct()
        {
            add_filter('woocommerce_checkout_fields', [$this, 'simplify_woocommerce_checkout_billing']);
        }

        /**
         * Modify checkout fields based on the rules array.
         * 
         * @param array $fields
         * @return array
         */
        public function simplify_woocommerce_checkout_billing($fields)
        {
            // 1. Remove the specified physical address fields
            foreach ($this->rules['remove_billing_fields'] as $field_to_remove) {
                if (isset($fields['billing'][$field_to_remove])) {
                    unset($fields['billing'][$field_to_remove]);
                }
            }

            // 2. Make the specified fields mandatory
            foreach ($this->rules['require_billing_fields'] as $field_to_require) {
                if (isset($fields['billing'][$field_to_require])) {
                    $fields['billing'][$field_to_require]['required'] = true;
                }
            }

            return $fields;
        }
    }

    // Initialize the class
    new WC_Checkout_Fields_Manager();
}
