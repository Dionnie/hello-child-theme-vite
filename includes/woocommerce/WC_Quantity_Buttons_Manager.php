<?php

if (!class_exists('WC_Quantity_Buttons_Manager')) {

    class WC_Quantity_Buttons_Manager
    {
        /**
         * Structured configuration array for quantity buttons and auto-update behavior.
         */
        private $config = [
            'minus_btn_class' => 'qty-set qty-minus',
            'minus_btn_text'  => '-',
            'plus_btn_class'  => 'qty-set qty-plus',
            'plus_btn_text'   => '+',
            'debounce_delay'  => 300, // Delay in milliseconds before triggering the cart update
        ];

        public function __construct()
        {
            // Output minus button before quantity input
            add_action('woocommerce_before_quantity_input_field', [$this, 'add_minus_button']);

            // Output plus button after quantity input
            add_action('woocommerce_after_quantity_input_field', [$this, 'add_plus_button']);

            // Enqueue cart auto-update JavaScript
            add_action('template_redirect', [$this, 'enqueue_auto_update_cart_js']);
        }

        /**
         * Output minus button before quantity input
         */
        public function add_minus_button()
        {
            echo sprintf(
                '<button type="button" class="%s">%s</button>',
                esc_attr($this->config['minus_btn_class']),
                esc_html($this->config['minus_btn_text'])
            );
        }

        /**
         * Output plus button after quantity input
         */
        public function add_plus_button()
        {
            echo sprintf(
                '<button type="button" class="%s">%s</button>',
                esc_attr($this->config['plus_btn_class']),
                esc_html($this->config['plus_btn_text'])
            );
        }

        /**
         * Enqueue JavaScript to auto-update cart on quantity change
         */
        public function enqueue_auto_update_cart_js()
        {
            // Only load this script on the cart page
            if (!is_cart()) {
                return;
            }

            $delay = absint($this->config['debounce_delay']);

            $js = "
                var timeout; 
                $(document.body).on('change input', 'input.qty', function(){
                    if ( timeout !== undefined ) clearTimeout( timeout );
                    timeout = setTimeout(function() {
                        $('[name=update_cart]').trigger('click'); // trigger cart update
                    }, {$delay} );
                });
            ";

            wc_enqueue_js($js);
        }
    }

    // Initialize the class
    new WC_Quantity_Buttons_Manager();
}
