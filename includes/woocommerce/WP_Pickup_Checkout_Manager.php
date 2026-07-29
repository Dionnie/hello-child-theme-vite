<?php

// -----------------------------------------------------------------------------
// 1. ADD CUSTOM SETTINGS TAB TO WOOCOMMERCE
// -----------------------------------------------------------------------------

if (!class_exists('WC_Pickup_Settings_Tab')) {
    class WC_Pickup_Settings_Tab
    {
        public static function init()
        {
            add_filter('woocommerce_settings_tabs_array', [__CLASS__, 'add_settings_tab'], 50);
            add_action('woocommerce_settings_tabs_pickup_options', [__CLASS__, 'settings_tab']);
            add_action('woocommerce_update_options_pickup_options', [__CLASS__, 'update_settings']);

            // Custom hooks to render and save our custom "days_checkboxes" field type
            add_action('woocommerce_admin_field_days_checkboxes', [__CLASS__, 'render_days_checkboxes']);
            add_action('woocommerce_update_option_days_checkboxes', [__CLASS__, 'save_days_checkboxes']);
        }

        public static function add_settings_tab($settings_tabs)
        {
            $settings_tabs['pickup_options'] = __('Pickup Options', 'woocommerce');
            return $settings_tabs;
        }

        public static function settings_tab()
        {
            woocommerce_admin_fields(self::get_settings());
        }

        public static function update_settings()
        {
            woocommerce_update_options(self::get_settings());
        }

        public static function get_settings()
        {
            $settings = [
                'section_title' => [
                    'name'     => __('Local Pickup Rules & Exceptions', 'woocommerce'),
                    'type'     => 'title',
                    'desc'     => __('Configure the rules for when customers can schedule order pickups.', 'woocommerce'),
                    'id'       => 'wc_pickup_options_section_title'
                ],
                'lead_time_days' => [
                    'name'     => __('Lead Time (Days)', 'woocommerce'),
                    'type'     => 'number',
                    'desc'     => __('Minimum number of days in advance an order must be placed.', 'woocommerce'),
                    'id'       => 'wc_pickup_lead_time_days',
                    'default'  => 2,
                    'custom_attributes' => ['min' => 0]
                ],
                'allowed_days' => [
                    'name'     => __('Available Days', 'woocommerce'),
                    'type'     => 'days_checkboxes',
                    'desc'     => __('Select the days of the week your store allows pickups.', 'woocommerce'),
                    'id'       => 'wc_pickup_allowed_days',
                    'options'  => [
                        0 => __('Sunday', 'woocommerce'),
                        1 => __('Monday', 'woocommerce'),
                        2 => __('Tuesday', 'woocommerce'),
                        3 => __('Wednesday', 'woocommerce'),
                        4 => __('Thursday', 'woocommerce'),
                        5 => __('Friday', 'woocommerce'),
                        6 => __('Saturday', 'woocommerce'),
                    ],
                    'default'  => [0, 2, 3, 4, 5, 6]
                ],
                'pickup_time_start' => [
                    'name'     => __('Opening Time', 'woocommerce'),
                    'type'     => 'time',
                    'id'       => 'wc_pickup_time_start',
                    'default'  => '10:30',
                ],
                'pickup_time_end' => [
                    'name'     => __('Closing Time', 'woocommerce'),
                    'type'     => 'time',
                    'id'       => 'wc_pickup_time_end',
                    'default'  => '18:00',
                ],
                'blackout_dates' => [
                    'name'     => __('Blackout Dates / Holidays', 'woocommerce'),
                    'type'     => 'textarea',
                    'desc'     => __('Enter specific dates when pickup is unavailable (e.g., holidays). <strong>Format: YYYY-MM-DD. Enter one date per line.</strong>', 'woocommerce'),
                    'id'       => 'wc_pickup_blackout_dates',
                    'default'  => '',
                    'css'      => 'height: 100px;'
                ],
                'section_end' => [
                    'type' => 'sectionend',
                    'id'   => 'wc_pickup_options_section_end'
                ]
            ];
            return apply_filters('wc_pickup_settings', $settings);
        }

        public static function render_days_checkboxes($value)
        {
            $option_value = get_option($value['id'], $value['default']);
            if (!is_array($option_value)) $option_value = [];

            $tooltip_html = wc_help_tip($value['desc']);

            echo '<tr valign="top">';
            echo '<th scope="row" class="titledesc">' . esc_html($value['name']) . ' ' . $tooltip_html . '</th>';
            echo '<td class="forminp forminp-checkboxes">';
            echo '<fieldset>';
            foreach ($value['options'] as $key => $label) {
                $checked = in_array($key, $option_value) ? 'checked="checked"' : '';
                echo '<label style="display:block; margin-bottom:5px;">';
                echo '<input type="checkbox" name="' . esc_attr($value['id']) . '[]" value="' . esc_attr($key) . '" ' . $checked . ' /> ' . esc_html($label);
                echo '</label>';
            }
            echo '</fieldset>';
            echo '</td>';
            echo '</tr>';
        }

        public static function save_days_checkboxes($value)
        {
            $option_value = isset($_POST[$value['id']]) ? array_map('intval', $_POST[$value['id']]) : [];
            update_option($value['id'], $option_value);
        }
    }
    WC_Pickup_Settings_Tab::init();
}

// -----------------------------------------------------------------------------
// 2. CHECKOUT MANAGER CLASS (WITH 30 MINUTE INCREMENTS)
// -----------------------------------------------------------------------------

if (!class_exists('WC_Pickup_Checkout_Manager')) {

    class WC_Pickup_Checkout_Manager
    {
        public function __construct()
        {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_datepicker_scripts']);
            add_action('woocommerce_after_order_notes', [$this, 'add_pickup_fields_to_checkout']);
            add_action('woocommerce_checkout_process', [$this, 'validate_pickup_fields']);
            add_action('woocommerce_checkout_create_order', [$this, 'save_pickup_fields_to_order'], 10, 2);
            add_action('woocommerce_admin_order_data_after_billing_address', [$this, 'edit_pickup_fields_admin'], 10, 1);
            add_action('woocommerce_process_shop_order_meta', [$this, 'save_pickup_fields_admin'], 10, 1);
            add_filter('woocommerce_email_order_meta_fields', [$this, 'add_pickup_fields_to_emails'], 10, 3);
        }

        public function enqueue_datepicker_scripts()
        {
            if (is_checkout() && !is_wc_endpoint_url('order-received')) {
                wp_enqueue_style('flatpickr-style', 'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css', [], '4.6.13');
                wp_enqueue_script('flatpickr-script', 'https://cdn.jsdelivr.net/npm/flatpickr', [], '4.6.13', true);
            }
        }

        private function get_rules()
        {
            $blackout_raw = get_option('wc_pickup_blackout_dates', '');
            $blackout_dates = array_values(array_filter(array_map('trim', explode("\n", $blackout_raw))));

            $allowed_days_raw = get_option('wc_pickup_allowed_days', false);
            if ($allowed_days_raw === false) {
                $allowed_days_raw = [0, 2, 3, 4, 5, 6];
            }
            $allowed_days = array_values(array_map('intval', $allowed_days_raw));

            return [
                'allowed_days'      => $allowed_days,
                'lead_time_days'    => (int) get_option('wc_pickup_lead_time_days', 2),
                'pickup_time_start' => get_option('wc_pickup_time_start', '10:30'),
                'pickup_time_end'   => get_option('wc_pickup_time_end', '18:00'),
                'blackout_dates'    => $blackout_dates
            ];
        }

        public function add_pickup_fields_to_checkout($checkout)
        {
            $rules = $this->get_rules();

            $start_label = date('g:i A', strtotime($rules['pickup_time_start']));
            $end_label   = date('g:i A', strtotime($rules['pickup_time_end']));
            $min_date_string = date('Y-m-d', strtotime("+{$rules['lead_time_days']} days"));

            $js_rules = [
                'min_date'       => $min_date_string,
                'allowed_days'   => $rules['allowed_days'],
                'blackout_dates' => $rules['blackout_dates'],
                'time_start'     => $rules['pickup_time_start'],
                'time_end'       => $rules['pickup_time_end']
            ];

            echo '<div id="custom_pickup_fields" style="margin-bottom: 1em;"><h3>' . __('Pickup Details') . '</h3>';

            woocommerce_form_field('_pickup_date', [
                'type'              => 'text',
                'class'             => [''],
                'input_class'       => ['custom_pickup_datepicker'],
                'label'             => __('Pickup Date'),
                'required'          => true,
                'placeholder'       => 'Select a date...',
                'custom_attributes' => [
                    'readonly' => 'readonly',
                    'style' => 'background-color: #fff;'
                ]
            ], $checkout->get_value('_pickup_date'));

            woocommerce_form_field('_pickup_time', [
                'type'              => 'text',
                'class'             => [''],
                'input_class'       => ['custom_pickup_timepicker'],
                'label'             => sprintf(__('Pickup Time (%s - %s)'), $start_label, $end_label),
                'required'          => true,
                'placeholder'       => 'Select a time...',
                'custom_attributes' => [
                    'readonly' => 'readonly',
                    'style' => 'background-color: #fff;'
                ]
            ], $checkout->get_value('_pickup_time'));

            echo '<div class="clear"></div></div>';

?>
            <script type="text/javascript">
                jQuery(document).ready(function($) {
                    var pickupRules = <?php echo json_encode($js_rules); ?>;
                    var allowedDays = (pickupRules.allowed_days || []).map(Number);
                    var blackoutDates = pickupRules.blackout_dates || [];

                    var fpDateInstance = null;
                    var fpTimeInstance = null;

                    function initPickupPickers() {
                        var dateInput = document.querySelector('.custom_pickup_datepicker');
                        var timeInput = document.querySelector('.custom_pickup_timepicker');

                        if (typeof flatpickr !== 'undefined') {

                            // 1. Initialize Date Picker
                            if (dateInput) {
                                var disableRules = [
                                    function(date) {
                                        return $.inArray(date.getDay(), allowedDays) === -1;
                                    }
                                ].concat(blackoutDates);

                                fpDateInstance = flatpickr(dateInput, {
                                    dateFormat: "Y-m-d",
                                    minDate: pickupRules.min_date,
                                    disable: disableRules
                                });
                            }

                            // 2. Initialize Time Picker with 30-minute increments
                            if (timeInput) {
                                fpTimeInstance = flatpickr(timeInput, {
                                    enableTime: true,
                                    noCalendar: true,
                                    dateFormat: "H:i",
                                    altInput: true,
                                    altFormat: "h:i K",
                                    minTime: pickupRules.time_start,
                                    maxTime: pickupRules.time_end,
                                    minuteIncrement: 30 // Forces time to snap to 30-minute intervals
                                });
                            }
                        }
                    }

                    initPickupPickers();

                    $(document.body).on('updated_checkout', function() {
                        if (fpDateInstance) fpDateInstance.destroy();
                        if (fpTimeInstance) fpTimeInstance.destroy();
                        initPickupPickers();
                    });
                });
            </script>
<?php
        }

        public function validate_pickup_fields()
        {
            $pickup_date = isset($_POST['_pickup_date']) ? sanitize_text_field($_POST['_pickup_date']) : '';
            $pickup_time = isset($_POST['_pickup_time']) ? sanitize_text_field($_POST['_pickup_time']) : '';

            if (empty($pickup_date)) {
                wc_add_notice(__('Please select a Pickup Date.'), 'error');
                return;
            }
            if (empty($pickup_time)) {
                wc_add_notice(__('Please select a Pickup Time.'), 'error');
                return;
            }

            $rules = $this->get_rules();
            $date_obj = DateTime::createFromFormat('Y-m-d', $pickup_date);

            if ($date_obj) {
                $min_date = new DateTime("today +{$rules['lead_time_days']} days");
                if ($date_obj < $min_date) {
                    wc_add_notice(sprintf(__('Orders must be placed at least %d days in advance. Earliest pickup is %s.'), $rules['lead_time_days'], $min_date->format('F j, Y')), 'error');
                }

                $day_of_week = (int) $date_obj->format('w');
                if (!in_array($day_of_week, (array) $rules['allowed_days'])) {
                    $day_name = $date_obj->format('l');
                    wc_add_notice(sprintf(__('Pickups are not available on %ss. Please choose a different day.'), $day_name), 'error');
                }

                $formatted_date = $date_obj->format('Y-m-d');
                if (in_array($formatted_date, $rules['blackout_dates'])) {
                    wc_add_notice(sprintf(__('We are closed or unavailable for pickups on %s. Please select another date.'), $date_obj->format('F j, Y')), 'error');
                }
            } else {
                wc_add_notice(__('Invalid date format.'), 'error');
            }

            $time_timestamp = strtotime($pickup_time);
            $start_time = strtotime($rules['pickup_time_start']);
            $end_time = strtotime($rules['pickup_time_end']);

            if ($time_timestamp < $start_time || $time_timestamp > $end_time) {
                $start_formatted = date('g:i A', $start_time);
                $end_formatted = date('g:i A', $end_time);
                wc_add_notice(sprintf(__('Pickup time must be between %s and %s.'), $start_formatted, $end_formatted), 'error');
            }
        }

        public function save_pickup_fields_to_order($order, $data)
        {
            if (!empty($_POST['_pickup_date'])) {
                $order->update_meta_data('_pickup_date', sanitize_text_field($_POST['_pickup_date']));
            }
            if (!empty($_POST['_pickup_time'])) {
                $order->update_meta_data('_pickup_time', sanitize_text_field($_POST['_pickup_time']));
            }
        }

        public function edit_pickup_fields_admin($order)
        {
            $date = $order->get_meta('_pickup_date', true);
            $time = $order->get_meta('_pickup_time', true);

            echo '<div class="clear"></div>';
            echo '<h4>' . __('Pickup Details (Editable)') . '</h4>';
            echo '<p><label>' . __('Pickup Date') . ':</label><br>';
            echo '<input type="date" name="_pickup_date" value="' . esc_attr($date) . '" style="width:100%; max-width:250px;" /></p>';
            echo '<p><label>' . __('Pickup Time') . ':</label><br>';
            echo '<input type="time" name="_pickup_time" value="' . esc_attr($time) . '" style="width:100%; max-width:250px;" /></p>';
        }

        public function save_pickup_fields_admin($order_id)
        {
            $order = wc_get_order($order_id);
            if (!$order) return;

            if (isset($_POST['_pickup_date'])) {
                $order->update_meta_data('_pickup_date', sanitize_text_field($_POST['_pickup_date']));
            }
            if (isset($_POST['_pickup_time'])) {
                $order->update_meta_data('_pickup_time', sanitize_text_field($_POST['_pickup_time']));
            }
            $order->save();
        }

        public function add_pickup_fields_to_emails($fields, $sent_to_admin, $order)
        {
            $date = $order->get_meta('_pickup_date', true);
            $time = $order->get_meta('_pickup_time', true);

            if ($date) {
                $fields['_pickup_date'] = [
                    'label' => __('Pickup Date'),
                    'value' => date_i18n(get_option('date_format'), strtotime($date)),
                ];
            }
            if ($time) {
                $fields['_pickup_time'] = [
                    'label' => __('Pickup Time'),
                    'value' => date('g:i A', strtotime($time)),
                ];
            }
            return $fields;
        }
    }

    new WC_Pickup_Checkout_Manager();
}
