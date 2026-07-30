<?php

namespace HelloChild\Setup;

/**
 * Class Elementor_Theme_Colors
 * 
 * Programmatically injects a predefined Vite/SCSS color palette 
 * into the active Elementor Kit upon theme activation.
 */
class Elementor_Theme_Colors
{

    /**
     * Initialize the class and register hooks.
     */
    public function __construct()
    {
        // Run when the theme is activated
        add_action('after_switch_theme', [$this, 'inject_global_colors']);
    }

    /**
     * Main execution method to update the Elementor Kit meta.
     */
    public function inject_global_colors()
    {
        $active_kit_id = get_option('elementor_active_kit');

        // Bail if Elementor kit doesn't exist yet
        if (! $active_kit_id) {
            return;
        }

        $kit_settings = get_post_meta($active_kit_id, '_elementor_page_settings', true);

        if (! is_array($kit_settings)) {
            $kit_settings = [];
        }

        // Overwrite custom colors with our predefined array
        $kit_settings['custom_colors'] = $this->get_color_palette();

        // Save back to the DB
        update_post_meta($active_kit_id, '_elementor_page_settings', $kit_settings);

        // Clear Elementor CSS cache so changes reflect instantly
        if (class_exists('\Elementor\Plugin')) {
            \Elementor\Plugin::$instance->files_manager->clear_cache();
        }
    }

    /**
     * Retrieves the predefined color palette array.
     * 
     * @return array
     */
    private function get_color_palette(): array
    {
        return [
            // Primary
            ['_id' => 'primary-50', 'title' => 'Primary 50', 'color' => 'rgba(255, 248, 237, 1)'],
            ['_id' => 'primary-100', 'title' => 'Primary 100', 'color' => 'rgba(254, 238, 210, 1)'],
            ['_id' => 'primary-200', 'title' => 'Primary 200', 'color' => 'rgba(253, 226, 183, 1)'],
            ['_id' => 'primary-300', 'title' => 'Primary 300', 'color' => 'rgba(245, 209, 157, 1)'],
            ['_id' => 'primary-400', 'title' => 'Primary 400', 'color' => 'rgba(227, 182, 126, 1)'],
            ['_id' => 'primary-500', 'title' => 'Primary 500', 'color' => 'rgba(197, 149, 93, 1)'],
            ['_id' => 'primary-600', 'title' => 'Primary 600', 'color' => 'rgba(157, 114, 66, 1)'],
            ['_id' => 'primary-700', 'title' => 'Primary 700', 'color' => 'rgba(117, 82, 47, 1)'],
            ['_id' => 'primary-800', 'title' => 'Primary 800', 'color' => 'rgba(82, 52, 28, 1)'],
            ['_id' => 'primary-900', 'title' => 'Primary 900', 'color' => 'rgba(55, 31, 15, 1)'],
            ['_id' => 'primary-950', 'title' => 'Primary 950', 'color' => 'rgba(34, 17, 8, 1)'],

            // Secondary
            ['_id' => 'secondary-50', 'title' => 'Secondary 50', 'color' => 'rgba(255, 243, 240, 1)'],
            ['_id' => 'secondary-100', 'title' => 'Secondary 100', 'color' => 'rgba(255, 226, 220, 1)'],
            ['_id' => 'secondary-200', 'title' => 'Secondary 200', 'color' => 'rgba(255, 196, 184, 1)'],
            ['_id' => 'secondary-300', 'title' => 'Secondary 300', 'color' => 'rgba(255, 159, 140, 1)'],
            ['_id' => 'secondary-400', 'title' => 'Secondary 400', 'color' => 'rgba(244, 112, 88, 1)'],
            ['_id' => 'secondary-500', 'title' => 'Secondary 500', 'color' => 'rgba(230, 76, 60, 1)'],
            ['_id' => 'secondary-600', 'title' => 'Secondary 600', 'color' => 'rgba(198, 63, 49, 1)'],
            ['_id' => 'secondary-700', 'title' => 'Secondary 700', 'color' => 'rgba(163, 50, 39, 1)'],
            ['_id' => 'secondary-800', 'title' => 'Secondary 800', 'color' => 'rgba(126, 39, 30, 1)'],
            ['_id' => 'secondary-900', 'title' => 'Secondary 900', 'color' => 'rgba(89, 27, 21, 1)'],
            ['_id' => 'secondary-950', 'title' => 'Secondary 950', 'color' => 'rgba(54, 16, 12, 1)'],

            // Accent
            ['_id' => 'accent-50', 'title' => 'Accent 50', 'color' => 'rgba(235, 245, 252, 1)'],
            ['_id' => 'accent-100', 'title' => 'Accent 100', 'color' => 'rgba(212, 231, 247, 1)'],
            ['_id' => 'accent-200', 'title' => 'Accent 200', 'color' => 'rgba(173, 208, 238, 1)'],
            ['_id' => 'accent-300', 'title' => 'Accent 300', 'color' => 'rgba(122, 177, 223, 1)'],
            ['_id' => 'accent-400', 'title' => 'Accent 400', 'color' => 'rgba(63, 131, 195, 1)'],
            ['_id' => 'accent-500', 'title' => 'Accent 500', 'color' => 'rgba(11, 81, 137, 1)'],
            ['_id' => 'accent-600', 'title' => 'Accent 600', 'color' => 'rgba(9, 69, 117, 1)'],
            ['_id' => 'accent-700', 'title' => 'Accent 700', 'color' => 'rgba(8, 57, 97, 1)'],
            ['_id' => 'accent-800', 'title' => 'Accent 800', 'color' => 'rgba(6, 45, 76, 1)'],
            ['_id' => 'accent-900', 'title' => 'Accent 900', 'color' => 'rgba(4, 33, 56, 1)'],
            ['_id' => 'accent-950', 'title' => 'Accent 950', 'color' => 'rgba(2, 19, 34, 1)'],

            // Neutral
            ['_id' => 'neutral-50', 'title' => 'Neutral 50', 'color' => 'rgba(250, 250, 250, 1)'],
            ['_id' => 'neutral-100', 'title' => 'Neutral 100', 'color' => 'rgba(245, 245, 245, 1)'],
            ['_id' => 'neutral-200', 'title' => 'Neutral 200', 'color' => 'rgba(229, 229, 229, 1)'],
            ['_id' => 'neutral-300', 'title' => 'Neutral 300', 'color' => 'rgba(212, 212, 212, 1)'],
            ['_id' => 'neutral-400', 'title' => 'Neutral 400', 'color' => 'rgba(163, 163, 163, 1)'],
            ['_id' => 'neutral-500', 'title' => 'Neutral 500', 'color' => 'rgba(115, 115, 115, 1)'],
            ['_id' => 'neutral-600', 'title' => 'Neutral 600', 'color' => 'rgba(82, 82, 82, 1)'],
            ['_id' => 'neutral-700', 'title' => 'Neutral 700', 'color' => 'rgba(64, 64, 64, 1)'],
            ['_id' => 'neutral-800', 'title' => 'Neutral 800', 'color' => 'rgba(38, 38, 38, 1)'],
            ['_id' => 'neutral-900', 'title' => 'Neutral 900', 'color' => 'rgba(23, 23, 23, 1)'],
            ['_id' => 'neutral-950', 'title' => 'Neutral 950', 'color' => 'rgba(10, 10, 10, 1)'],

            // Black
            ['_id' => 'black-50', 'title' => 'Black 50', 'color' => 'rgba(0, 0, 0, 0.05)'],
            ['_id' => 'black-100', 'title' => 'Black 100', 'color' => 'rgba(0, 0, 0, 0.1)'],
            ['_id' => 'black-200', 'title' => 'Black 200', 'color' => 'rgba(0, 0, 0, 0.2)'],
            ['_id' => 'black-300', 'title' => 'Black 300', 'color' => 'rgba(0, 0, 0, 0.3)'],
            ['_id' => 'black-400', 'title' => 'Black 400', 'color' => 'rgba(0, 0, 0, 0.4)'],
            ['_id' => 'black-500', 'title' => 'Black 500', 'color' => 'rgba(0, 0, 0, 0.5)'],
            ['_id' => 'black-600', 'title' => 'Black 600', 'color' => 'rgba(0, 0, 0, 0.6)'],
            ['_id' => 'black-700', 'title' => 'Black 700', 'color' => 'rgba(0, 0, 0, 0.7)'],
            ['_id' => 'black-800', 'title' => 'Black 800', 'color' => 'rgba(0, 0, 0, 0.8)'],
            ['_id' => 'black-900', 'title' => 'Black 900', 'color' => 'rgba(0, 0, 0, 0.9)'],
            ['_id' => 'black-950', 'title' => 'Black 950', 'color' => 'rgba(0, 0, 0, 1)'],

            // White
            ['_id' => 'white-50', 'title' => 'White 50', 'color' => 'rgba(255, 255, 255, 0.05)'],
            ['_id' => 'white-100', 'title' => 'White 100', 'color' => 'rgba(255, 255, 255, 0.1)'],
            ['_id' => 'white-200', 'title' => 'White 200', 'color' => 'rgba(255, 255, 255, 0.2)'],
            ['_id' => 'white-300', 'title' => 'White 300', 'color' => 'rgba(255, 255, 255, 0.3)'],
            ['_id' => 'white-400', 'title' => 'White 400', 'color' => 'rgba(255, 255, 255, 0.4)'],
            ['_id' => 'white-500', 'title' => 'White 500', 'color' => 'rgba(255, 255, 255, 0.5)'],
            ['_id' => 'white-600', 'title' => 'White 600', 'color' => 'rgba(255, 255, 255, 0.6)'],
            ['_id' => 'white-700', 'title' => 'White 700', 'color' => 'rgba(255, 255, 255, 0.7)'],
            ['_id' => 'white-800', 'title' => 'White 800', 'color' => 'rgba(255, 255, 255, 0.8)'],
            ['_id' => 'white-900', 'title' => 'White 900', 'color' => 'rgba(255, 255, 255, 0.9)'],
            ['_id' => 'white-950', 'title' => 'White 950', 'color' => 'rgba(255, 255, 255, 1)'],

            // Utility Colors
            ['_id' => 'error-50', 'title' => 'Error 50', 'color' => '#fef2f2'],
            ['_id' => 'error-500', 'title' => 'Error 500', 'color' => '#dc2626'],
            ['_id' => 'error-900', 'title' => 'Error 900', 'color' => '#7f1d1d'],

            ['_id' => 'warning-50', 'title' => 'Warning 50', 'color' => '#fffbeb'],
            ['_id' => 'warning-500', 'title' => 'Warning 500', 'color' => '#d97706'],
            ['_id' => 'warning-900', 'title' => 'Warning 900', 'color' => '#78350f'],

            ['_id' => 'success-50', 'title' => 'Success 50', 'color' => '#f0fdf4'],
            ['_id' => 'success-500', 'title' => 'Success 500', 'color' => '#16a34a'],
            ['_id' => 'success-900', 'title' => 'Success 900', 'color' => '#14532d'],

            ['_id' => 'info-50', 'title' => 'Info 50', 'color' => '#eff6ff'],
            ['_id' => 'info-500', 'title' => 'Info 500', 'color' => '#2563eb'],
            ['_id' => 'info-900', 'title' => 'Info 900', 'color' => '#1e3a8a'],

            // Absolute Neutrals
            ['_id' => 'white', 'title' => 'White', 'color' => '#ffffff'],
            ['_id' => 'black', 'title' => 'Black', 'color' => '#000000'],
        ];
    }
}

// Instantiate the class to register the hooks
new Elementor_Theme_Colors();
