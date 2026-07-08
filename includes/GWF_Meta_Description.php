<?php

declare(strict_types=1);

class GWF_Meta_Description
{
    public function __construct() {}

    /**
     * Initializes the class and hooks into WordPress.
     */
    public function run(): void
    {
        add_action('wp_head', [$this, 'render'], 5);
    }

    /**
     * Orchestrates the fetching, cleaning, and outputting of the meta description.
     */
    public function render(): void
    {
        if (is_admin()) {
            return;
        }

        $description = $this->get_contextual_description();

        // Final fallback if the routing method returned empty
        if (empty($description)) {
            $description = (string) get_bloginfo('description');
        }

        $clean_description = $this->sanitize_and_truncate($description);

        printf(
            '<meta name="description" content="%s" />' . "\n",
            esc_attr($clean_description)
        );
    }

    /**
     * Determines the correct text based on the current template/context.
     */
    private function get_contextual_description(): string
    {
        // Homepage
        if (is_front_page() || is_home()) {
            return (string) get_bloginfo('description');
        }

        // WooCommerce Product
        if (function_exists('is_product') && is_product()) {
            /** @disregard P1010 */
            $product = wc_get_product(get_queried_object_id());

            /** @disregard P1009 */
            if ($product instanceof WC_Product) {
                $desc = $product->get_short_description();
                if (empty($desc)) {
                    $desc = $product->get_description();
                }
                return $product->get_name() . ' - ' . $desc;
            }
        }

        // Posts & Pages
        if (is_singular()) {
            $post = get_post();
            if ($post) {
                return !empty($post->post_excerpt) ? $post->post_excerpt : $post->post_content;
            }
        }

        // WooCommerce Product Category
        if (function_exists('is_product_category') && is_product_category()) {
            $term = get_queried_object();
            if ($term instanceof WP_Term && !empty($term->description)) {
                return $term->description;
            }
            return sprintf('Browse our %s products.', single_term_title('', false));
        }

        // WooCommerce Product Tag
        if (function_exists('is_product_tag') && is_product_tag()) {
            $term = get_queried_object();
            if ($term instanceof WP_Term && !empty($term->description)) {
                return $term->description;
            }
            return sprintf('Browse products tagged %s.', single_term_title('', false));
        }

        // Blog Categories
        if (is_category()) {
            $desc = category_description();
            return !empty($desc) ? $desc : sprintf('Articles filed under %s.', single_cat_title('', false));
        }

        // Blog Tags
        if (is_tag()) {
            $desc = tag_description();
            return !empty($desc) ? $desc : sprintf('Articles tagged %s.', single_tag_title('', false));
        }

        // Generic Archives
        if (is_archive()) {
            $desc = get_the_archive_description();
            return !empty($desc) ? $desc : (string) get_bloginfo('description');
        }

        return '';
    }

    /**
     * Cleans up the HTML and trims it down to the SEO-friendly 160 characters.
     */
    private function sanitize_and_truncate(string $description): string
    {
        $description = wp_strip_all_tags($description);
        $description = html_entity_decode($description, ENT_QUOTES, 'UTF-8');
        $description = (string) preg_replace('/\s+/', ' ', $description);
        $description = trim($description);

        if (mb_strlen($description) > 160) {
            $description = mb_substr($description, 0, 157) . '...';
        }

        return $description;
    }
}
