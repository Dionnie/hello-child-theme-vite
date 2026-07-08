<?php

define('COMPRESS_CSS',        true);
define('COMPRESS_SCRIPTS',    true);
define('CONCATENATE_SCRIPTS', true);
define('ENFORCE_GZIP',        true);

class GWF_Performance_Optimizer
{
    public function run(): void
    {
        add_action('after_setup_theme', [$this, 'theme_setup']);
        add_action('wp_enqueue_scripts', [$this, 'unload_assets'], 999);
        add_action('init', [$this, 'disable_emojis_and_bloat']);
        add_filter('should_load_separate_core_block_assets', '__return_true');

        // Extra full-optimization trims
        add_action('wp_head', [$this, 'clean_header_meta'], 1);
        add_filter('xmlrpc_enabled', '__return_false');
    }

    public function theme_setup(): void
    {
        add_theme_support('woocommerce-block-theme-has-button-styles');
        add_theme_support('html5', ['comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script']);
    }

    public function unload_assets(): void
    {
        $styles = ['wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles'];

        global $wp_styles;
        if (!empty($wp_styles->queue)) {
            foreach ($wp_styles->queue as $handle) {
                if (strpos($handle, 'wc-blocks') !== false) {
                    $styles[] = $handle;
                }
            }
        }

        foreach (array_unique($styles) as $style) {
            wp_dequeue_style($style);
        }
    }

    public function disable_emojis_and_bloat(): void
    {
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');

        add_filter('tiny_mce_plugins', function ($plugins) {
            return is_array($plugins) ? array_diff($plugins, ['wpemoji']) : [];
        });
        add_filter('emoji_svg_url', '__return_false');
    }

    public function clean_header_meta(): void
    {
        remove_action('wp_head', 'rsd_link');                                // EditURI link
        remove_action('wp_head', 'wlwmanifest_link');                        // Windows Live Writer
        remove_action('wp_head', 'wp_generator');                            // WP Version number
        remove_action('wp_head', 'wp_shortlink_wp_head', 10);                // Shortlinks
        remove_action('wp_head', 'rest_output_link_wp_head', 10);            // WP REST API Link
        remove_action('wp_head', 'wp_oembed_add_discovery_links');            // oEmbed discovery links
    }
}
