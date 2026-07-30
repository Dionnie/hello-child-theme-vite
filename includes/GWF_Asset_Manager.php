<?php

class GWF_Asset_Manager
{

    public function __construct() {}

    public function run()
    {
        $is_dev_mode = defined('GWF_THEME_DEV_MODE') && GWF_THEME_DEV_MODE === true;
        $is_vite_scripts_enabled = false;

        if ($is_dev_mode) {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_vite_assets']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_vite_assets']);
            $is_vite_scripts_enabled = true;

            if ($is_vite_scripts_enabled) {
                add_action('wp_enqueue_scripts', [$this, 'enqueue_public_assets']);

                add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
            }
        } else {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_public_assets']);
            add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        }
    }

    /**
     * Enqueue Vite's HMR (Hot Module Replacement) client scripts.
     * * IMPORTANT: We MUST pass `null` as the version parameter (the 4th argument).
     * By default, WordPress appends `?ver=x.x.x` to enqueued scripts. However, Vite 
     * automatically injects an `import "/@vite/client"` statement into our main JS file. 
     * If the WP URL has a version string and the Vite auto-inject does not, the browser 
     * module registry treats them as two completely separate files. This causes the 
     * Vite client to execute twice, resulting in duplicate WebSocket connections 
     * and double-firing HMR events.
     */
    public function enqueue_vite_assets(): void
    {
        $vite_server = 'http://localhost:5173';
        $dependencies = [];
        $version = null; // Strictly null to prevent cache-busting strings

        wp_enqueue_script_module(
            'vite-client',
            $vite_server . '/@vite/client',
            $dependencies,
            $version
        );

        wp_enqueue_script_module(
            'vite-reload',
            $vite_server . '/src/reload.js',
            $dependencies,
            $version
        );
    }



    public function enqueue_public_assets(): void
    {
        $vite_helper = new GWF_Vite_Bridge();

        $entries = [
            'src/js/theme.js' => [
                'deps'      => [],
                'in_footer' => true,
            ],
            'src/css/theme.scss' => [
                // This ensures your theme CSS loads AFTER Elementor's frontend CSS
                'deps' => ['elementor-frontend'],
            ],

        ];

        $vite_helper->enqueue($entries);
    }

    public function enqueue_admin_assets(): void
    {
        $vite_helper = new GWF_Vite_Bridge();

        $entries = [];

        $vite_helper->enqueue($entries);
    }
}
