<?php
if (!defined('ABSPATH')) exit;

/**
 * Class EON_Customization
 */
class EON_Customization {

    private static $instance = null;

    public static function instance() {
        if (is_null(self::$instance) && !(self::$instance instanceof EON_Customization)) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     *  HOOKS
     */ 
    private function hooks() {

        add_action( 'wp_enqueue_scripts', [ $this, 'eon_enqueue_frontend_files' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_slider_admin_assets' ] );
        add_action( 'after_setup_theme', [ $this, 'eon_register_nav_menu' ], 10 );
        add_shortcode( 'eon_header', [ $this, 'eon_header_content' ] );
        add_shortcode( 'eon_medical_slider', [ $this, 'eon_medical_slider' ] );
        add_action( 'admin_menu', [$this, 'eon_add_slider_settings_page'] );
        add_action( 'admin_init', [ $this, 'save_slider_settings' ] );
        add_shortcode( 'eon_quote_form_for_product', [ $this, 'eon_products_quote_form_content'] );
        add_shortcode( 'eon_breadcrumbs', [ $this, 'eon_medical_breadcrumbs'] );
        add_shortcode( 'eon_sidebar', [ $this, 'eon_blog_sidebar_content'] );
        add_action( 'template_redirect', [ $this, 'redirect_shop_to_custom_page'] );
        add_action('woocommerce_after_add_to_cart_form', [ $this, 'eon_inquiry_form'] );
        add_action( 'wp_ajax_submit_quote_form', [$this, 'eon_submit_quote_form'] );
        add_action( 'wp_ajax_nopriv_submit_quote_form', [$this, 'eon_submit_quote_form'] );
        add_action( 'admin_menu', [$this, 'eon_medical_quotes_menu'] );
        // website searching
        add_action( 'wp_ajax_eon_medical_search_system', [$this, 'searching_to_the_website'] );
        add_action( 'wp_ajax_nopriv_eon_medical_search_system', [$this, 'searching_to_the_website'] );
        // Add posttype for the services
        add_action( 'init', [$this, 'eon_register_services_cpt'] );
        add_shortcode( 'eon_services_list', [$this, 'eon_services_shortcode'] );
        add_shortcode( 'eon_category_listing', [$this, 'eon_custom_category_listing_shortcode'] );
        // article tabs on parent product page
        add_shortcode( 'eon_articles_listing', [$this, 'eon_articles_listing_shortcode'] );
        add_action('wp_ajax_eon_filter_products', [$this, 'eon_filter_products_callback']);
        add_action('wp_ajax_nopriv_eon_filter_products', [$this, 'eon_filter_products_callback']);
        add_action( 'wp_ajax_eon_load_more_subcategories', [$this, 'eon_load_more_products_callback'] );
        add_action( 'wp_ajax_nopriv_eon_load_more_subcategories', [$this, 'eon_load_more_products_callback'] );
        add_action( 'pa_discipline_add_form_fields', [$this, 'eon_add_discipline_image_field'] );
        add_action( 'pa_discipline_edit_form_fields', [$this, 'eon_edit_discipline_image_field'], 10, 2 );
        add_action( 'created_pa_discipline', [$this, 'eon_handle_discipline_term_save'] );
        add_action( 'edited_pa_discipline', [$this, 'eon_handle_discipline_term_save'] );
        add_shortcode('discipline_catalog', [$this, 'eon_discipline_catalog_shortcode']);
    }

    /**
    * frontend Enqueue script
    */ 
    public function eon_enqueue_frontend_files() {

        $rand = rand( 999, 999999);
        wp_enqueue_style( 'eon-common-style', EON_ASSETS_URL.'css/common-frontend.css', [], $rand );
        wp_enqueue_style('eon-blog-style', EON_ASSETS_URL . 'css/blog-sidebar.css', [], $rand);
        wp_enqueue_style('eon-product-detail-style', EON_ASSETS_URL . 'css/eon-product-detail.css', [], $rand);
        wp_enqueue_script( 'eon-header-js', EON_ASSETS_URL . 'js/header.js', [ 'jquery' ], $rand, true );
        wp_enqueue_script( 'eon-product-grid-js', EON_ASSETS_URL . 'js/product-grid.js', [ 'jquery' ], $rand, true );
        wp_enqueue_style( 'eon-slider-style', EON_ASSETS_URL.'css/slider.css', [], $rand );
        wp_enqueue_script( 'eon-slider-js', EON_ASSETS_URL . 'js/slider.js', [ 'jquery' ], $rand, true ); 
        wp_enqueue_script( 'eon-product-detail-js', EON_ASSETS_URL . 'js/product-detail.js', [ 'jquery' ], $rand, true ); 
        wp_localize_script( 'eon-header-js', 'EON_MEDICAL', [
            'ajaxUrl'                           => admin_url( 'admin-ajax.php' ),
            
        ] );

        wp_localize_script( 'eon-product-detail-js', 'EON_MEDICAL_PRODUCT_DETAILS', [
            'ajaxUrl'                           => admin_url( 'admin-ajax.php' ),
            'security'                 => wp_create_nonce( 'send_quote_on_product_details' ),
        ] );

    }

    public function enqueue_slider_admin_assets( ) {
        wp_enqueue_media();
        wp_enqueue_script( 'eon-slider-admin-js', EON_ASSETS_URL . 'js/slider-admin.js', [ 'jquery' ], '1.0', true );
        wp_enqueue_script( 'eon-attribute-term-js', EON_ASSETS_URL . 'js/attribute-term.js', [ 'jquery' ], '1.0', true );
        wp_enqueue_style( 'eon-slider-admin-css', EON_ASSETS_URL . 'css/slider-admin.css', [], '1.0' );
    }
    /**
     *  Register Theme header
     */
    public function eon_register_nav_menu() {

        register_nav_menus( array(
            'eon_medical_header' => __( 'EON Medical Header', 'eon-customization' ),
        ) );
    }
    /**
    *  Header Shortcode
    */
    public function eon_header_content() {

        $rand = rand( 999, 999999);
        wp_enqueue_style( 'dashicons' );
        wp_enqueue_style( 'eon-header-style', EON_ASSETS_URL.'css/header.css', [], $rand );

        $menu_array = wp_get_nav_menu_items( 'eon-medical-header' );
        $menu_items = eon_get_meneus( $menu_array );

        ob_start();
        if ( file_exists( EON_TEMPLATES_DIR . 'header/header-template.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'header/header-template.php';
        }
        
        if ( file_exists( EON_TEMPLATES_DIR . 'header/search-modal-box-template.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'header/search-modal-box-template.php';
        }
        return ob_get_clean();
    }

    /**
    * Slider 
    */ 
    public function eon_medical_slider() {

        ob_start();

        if ( file_exists( EON_TEMPLATES_DIR . 'slider/slider-template.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'slider/slider-template.php';
        }
        return ob_get_clean();
    }

    /**
     * Slider backend setting
     * 
     */
    public function eon_add_slider_settings_page() {

        add_menu_page(
            __( 'Slider Settings', 'eon-customization' ),
            __( 'Slider Settings', 'eon-customization' ),
            'manage_options',
            'eon-slider-settings',
            [$this,'eon_render_slider_settings_page'],
            'dashicons-images-alt2',
            60
        );
    }

    
    /**
     * Renders the Medical Slider Settings admin page.
     *
     * Loads the admin form for adding/editing slides in the medical slider.
     * Uses a separate template for maintainability and uses text domain for translations.
     */
    public function eon_render_slider_settings_page() {

        $slides = get_option( 'eon_medical_slider', [] );

        if ( file_exists( EON_TEMPLATES_DIR . 'slider/admin-slider-settings-template.php' ) ) {
            require EON_TEMPLATES_DIR . 'slider/admin-slider-settings-template.php';
        } else {
            echo '<div class="notice notice-error"><p>' . esc_html__( 'Template file not found.', 'eon-customization' ) . '</p></div>';
        }
    }

    public function save_slider_settings() {
        
        if ( isset( $_POST['eon_save_slider'] ) && check_admin_referer( 'eon_save_slider_settings', 'eon_slider_nonce' ) ) {
            $slides = $_POST['slides'] ?? [];
            $cleaned = [];

            foreach ( $slides as $slide ) {
                $cleaned[] = [
                    'title'       => sanitize_text_field( $slide['title'] ),
                    'button'      => sanitize_text_field( $slide['button'] ),
                    'description' => sanitize_textarea_field( $slide['description'] ),
                    'anchor_text' => sanitize_text_field( $slide['anchor_text'] ?? '' ),
                    'link'        => esc_url_raw( $slide['link'] ),
                    'image'       => esc_url_raw( $slide['image'] ),
                    'overlay'     => isset( $slide['overlay'] ) ? 1 : 0,
                ];
            }

            update_option( 'eon_medical_slider', $cleaned );
        }
    }

    /**
     * Redirecting the shop page to our custom page
     */
    public function redirect_shop_to_custom_page() {

        if ( is_shop() ) {
            $custom_shop_url = site_url( '/product/' );
            wp_redirect( $custom_shop_url );
            exit;
        }
    }

    /**
     * Search products from the header search bar
     * @return void
     */
    public function eon_search_products() {

        check_ajax_referer( 'header_search_record_nonce', 'nonce' );

        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';

        if ( empty( $search_value ) ) {
            wp_send_json_error( [ 'message' => 'No search term provided' ] );
            wp_die();
        }

        $args = [
            'post_type'      => 'product',
            'posts_per_page' => 12,
            's'              => $search_value, 
            'post_status'    => 'publish',
        ];

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) {

            $results = [];
            while ( $query->have_posts() ) {

                $query->the_post();
                global $product;
                $results[] = [
                    'id'    => get_the_ID(),
                    'title' => get_the_title(),
                    'url'   => get_permalink(),
                    'image' => get_the_post_thumbnail(),
                    'image_url' => get_the_post_thumbnail_url(get_the_ID(), ''),
                    'description' => get_the_content(),
                ];
            }
            wp_reset_postdata();
            wp_send_json_success( [ 'records' => $results ] );
        } else {
            wp_send_json_error( [ 'message' => 'No products found' ] );
        }

        wp_die();
    }
    /**
     * Blog SideBar content
     */
    public function eon_blog_sidebar_content() {

        ob_start();

        if ( file_exists( EON_TEMPLATES_DIR . 'blog/blog-sidebar.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'blog/blog-sidebar.php';
        }
        return ob_get_clean();
    }
    /**
     *  Quote form 
     */ 
    public function eon_products_quote_form_content() {

        $rand = rand( 999, 999999 );

        wp_enqueue_style( 'fontawesome-style-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', [], $rand );
        wp_enqueue_script( 'fontawesome-js', 'https://kit.fontawesome.com/59ce829a91.js', [ 'jquery' ], $rand, true );
        ob_start();

        global $post;
        $selected_qty  = isset( $_GET['qty'] ) ? intval( $_GET['qty'] ) : 1;
        $product_id = $post->ID;
        ?>
        <div class="eon-single-quantity">
            <label for="quantity"><strong>Quantity:</strong></label>
            <div class="quantity-wrapper">
                <button type="button" class="minus">−</button>
                <input type="number" id="quantity" class="input-text qty text" name="quantity" value="<?php echo esc_attr( $selected_qty ); ?>" min="1" max="100" step="1">
                <button type="button" class="plus">+</button>
            </div>
        </div>
        <?php

        if ( file_exists( EON_TEMPLATES_DIR . 'product-detail/quote-form.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'product-detail/quote-form.php';
        }
        $content = ob_get_contents();
        ob_get_clean();
        return $content;
    }


    /**
    * added quote form before cart button
    */ 
    public function eon_inquiry_form() {

        echo do_shortcode('[eon_quote_form_for_product]');
    }

    /**
     * Submit Quote form
     */
    public function eon_submit_quote_form() {

        global $wpdb;
        $table_name = $wpdb->prefix . 'eon_medical_quotes';

        // Security check
        if ( ! isset( $_POST['security'] ) || ! wp_verify_nonce( $_POST['security'], 'send_quote_on_product_details' ) ) {
            wp_send_json( [ 'success' => false, 'message' => 'Security check failed. Please refresh and try again.' ] );
        }

        // Validate fields
        if ( empty( $_POST['name'] ) || empty( $_POST['email'] ) || empty( $_POST['product_id'] ) || empty( $_FILES['file'] ) ) {
            wp_send_json( [ 'success' => false, 'message' => 'All fields are required.' ] );
        }

        $product_id   = intval( $_POST['product_id'] );
        $data_type    = isset( $_POST['data_type'] ) ? ucwords( $_POST['data_type'] ) : '';
        $quantity     = isset( $_POST['product_quantity'] ) ? intval( $_POST['product_quantity'] ) : 1;

        if ( $product_id <= 0 ) {
            wp_send_json( [ 'success' => false, 'message' => 'Invalid product ID.' ] );
        }

        // Get product SKU
        $sku = get_post_meta( $product_id, '_sku', true );

        // Upload file
        $upload_dir = wp_upload_dir();
        $custom_dir = $upload_dir['basedir'] . '/eon_medical_quotes';

        if ( ! file_exists( $custom_dir ) ) {
            wp_mkdir_p( $custom_dir );
        }

        $file = $_FILES['file'];
        $file_name = time() . '-' . sanitize_file_name( $file['name'] );
        $file_path = $custom_dir . '/' . $file_name;

        if ( move_uploaded_file( $file['tmp_name'], $file_path ) ) {

            $file_url = $upload_dir['baseurl'] . '/eon_medical_quotes/' . $file_name;

            // Insert into custom table
            $inserted = $wpdb->insert(
                $table_name,
                [
                    'product_id' => $product_id,
                    'data_type'  => $data_type,
                    'name'       => sanitize_text_field( $_POST['name'] ),
                    'email'      => sanitize_email( $_POST['email'] ),
                    'file_url'   => esc_url( $file_url ),
                ],
                [ '%d', '%s', '%s', '%s', '%s' ]
            );

            if ( $inserted === false ) {
                wp_send_json( [ 'success' => false, 'message' => 'Database insert failed: ' . $wpdb->last_error ] );
            }

            // Save meta against the product
            update_post_meta( $product_id, '_quote_quantity', $quantity );
            update_post_meta( $product_id, '_quote_sku_used', $sku );

            wp_send_json( [
                'success'   => true,
                'message'   => 'Quote submitted successfully!',
                'file_url'  => $file_url,
            ] );

        } else {
            wp_send_json( [ 'success' => false, 'message' => 'File upload failed.' ] );
        }
    }

    /**
     *  Add admin menu
     */ 
    public function eon_medical_quotes_menu() {

        add_menu_page(
            'Eon Medical Quotes',    
            'Eon Quotes',            
            'manage_options',        
            'eon-medical-quotes',    
            [$this,'eon_display_quotes'], 
            'dashicons-clipboard',  
            25                 
        );
    }

    /**
     * Listing quote
     */
    public function eon_display_quotes() {

        global $wpdb;
        $table_name = $wpdb->prefix . 'eon_medical_quotes';
        $quotes = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY submitted_at DESC" );
        if ( file_exists( EON_TEMPLATES_DIR . 'product-detail/quote-listing.php' ) ) {
            require_once EON_TEMPLATES_DIR . 'product-detail/quote-listing.php';
        }

        // Handle delete action
        if ( isset( $_POST['eon_delete_quote_id'] ) ) {
            $quote_id = intval( $_POST['eon_delete_quote_id'] );
            $wpdb->delete( $table_name, array( 'id' => $quote_id ), array( '%d' ) );
            wp_redirect( $_SERVER['REQUEST_URI'] );
            exit;
        }
    }

    /**
    * Breadcrumbs 
    */ 
    public function eon_medical_breadcrumbs(){

        if ( is_front_page() ) {
            return;
        }

        global $post;
        $excluded_pages = array( 'contact-us', 'media-library' );

        if ( is_page( $excluded_pages ) ) {
            return false;
        }

        $breadcrumb = '<nav class="eon-medical-breadcrumbs"><ul>';
        $breadcrumb .= '<li><a href="' . home_url() . '">Home</a></li>';

        if ( is_home() ) {
            $breadcrumb .= '<li>Blog</li>';
        } elseif ( is_single() ) {
            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                $breadcrumb .= '<li>' . esc_html( $categories[0]->name ) . '</li>';
            }
            $breadcrumb .= '<li>' . get_the_title() . '</li>';
        } elseif ( is_page() ) {
            if ( $post->post_parent ) {
                $ancestors = array_reverse( get_post_ancestors( $post->ID ) );
                foreach ( $ancestors as $ancestor ) {
                    $breadcrumb .= '<li><a href="' . get_permalink( $ancestor ) . '">' . get_the_title( $ancestor ) . '</a></li>';
                }
            }
            $breadcrumb .= '<li>' . get_the_title() . '</li>';
        } elseif ( is_category() ) {
            $breadcrumb .= '<li>' . single_cat_title( '', false ) . '</li>';
        } elseif ( is_post_type_archive() ) {
            $breadcrumb .= '<li>' . post_type_archive_title( '', false ) . '</li>';
        } elseif ( is_tag() ) {
            $breadcrumb .= '<li>Tag: ' . single_tag_title( '', false ) . '</li>';
        } elseif ( is_search() ) {
            $breadcrumb .= '<li>Search results for "' . get_search_query() . '"</li>';
        } elseif ( is_404() ) {
            $breadcrumb .= '<li>404 Not Found</li>';
        }

        $breadcrumb .= '</ul></nav>';

        return $breadcrumb;
    }

    /*
    * Handles AJAX live search for products, posts, and services.
    * Returns a highlighted results dropdown.
    */
    public function searching_to_the_website() {

        if ( ! isset( $_POST['search'] ) ) {
            wp_die();
        }

        $search_query = sanitize_text_field( $_POST['search'] );
        $highlighted_query = preg_quote( $search_query, '/' );

        // Get matching WooCommerce products
        $products = wc_get_products( [
            'limit'  => -1,
            'status' => 'publish',
            's'      => $search_query,
        ] );

        // Get matching posts and services
        $args = [
            'post_type'      => [ 'post', 'services' ],
            'posts_per_page' => -1,
            's'              => $search_query,
            'post_status'    => 'publish',
        ];
        $posts = new WP_Query( $args );

        ob_start();

        if ( file_exists( EON_TEMPLATES_DIR . 'header/search-results-template.php' ) ) {
            include EON_TEMPLATES_DIR . 'header/search-results-template.php';
        } else {
            echo '<div class="no-results">' . esc_html__( 'Search template not found.', 'eon-customization' ) . '</div>';
        }

        wp_reset_postdata();

        wp_die( ob_get_clean() );
    }


    /**
     *  Added custom post type
     */ 
    public function eon_register_services_cpt() {

        $labels = array(
            'name'               => 'Services',
            'singular_name'      => 'Service',
            'menu_name'          => 'Services',
            'name_admin_bar'     => 'Service',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Service',
            'new_item'           => 'New Service',
            'edit_item'          => 'Edit Service',
            'view_item'          => 'View Service',
            'all_items'          => 'All Services',
            'search_items'       => 'Search Services',
            'not_found'          => 'No services found',
            'not_found_in_trash' => 'No services found in Trash',
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-admin-tools',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
            'rewrite'            => array( 'slug' => 'services' ),
            'show_in_rest'       => true, 
        );

        register_post_type( 'services', $args );
    }

    /**
     *  Eon medical services list
     */
    public function eon_services_shortcode() {

        ob_start();

        $args = array(
            'post_type'      => 'services',
            'posts_per_page' => -1,
            'order'          => 'ASC',
            'orderby'        => 'title'
        );

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) { ?>
            <div class="eon-services-grid">
                <?php while ( $query->have_posts() ) { 
                    $query->the_post(); ?>
                    <div class="eon-service-item">
                        <a href="<?php the_permalink(); ?>">
                            <span class="icon">➤</span> <?php echo __( get_the_title(), 'eon-customization' ); ?>
                        </a>
                    </div>
                <?php } ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php } else { ?>
            <p><?php echo __( 'No services found.', 'eon-customization' ); ?></p>
        <?php }

        return ob_get_clean();
    } 

    /**
     * Outputs a product category listing based on the selected discipline.
     *
     * This shortcode displays WooCommerce product categories filtered by a custom taxonomy (`pa_discipline`).
     * If a `discipline` is provided via the URL, only categories containing products with that discipline are shown.
     * The markup is loaded from a separate template file inside the plugin's `templates` folder.
     *
     * Usage: [eon_category_listing]
     *
     * @param array $atts Shortcode attributes. Supported: 'is_show_case' => 'false'.
     * @return string HTML output of the category listing or a fallback message.
     */
    public function eon_custom_category_listing_shortcode( $atts = array() ) {

        $rand = rand( 999, 999999 );
        wp_enqueue_style( 'eon-category-listing-style', EON_ASSETS_URL . 'css/category-listing.css', [], $rand );

        $atts = shortcode_atts( array(
            'is_show_case' => 'false',
        ), $atts );

        $taxonomy_filter = [];
        $discipline_slug = isset($_GET['discipline']) ? sanitize_title($_GET['discipline']) : '';
        $heading_html = '';
        $discipline_term = null;
        $category_ids = [];

        if ( $discipline_slug ) {
            $discipline_term = get_term_by('slug', $discipline_slug, 'pa_discipline');

            if ( $discipline_term ) {
                $product_ids = get_posts([
                    'post_type'      => 'product',
                    'fields'         => 'ids',
                    'posts_per_page' => -1,
                    'tax_query'      => [
                        [
                            'taxonomy' => 'pa_discipline',
                            'field'    => 'slug',
                            'terms'    => $discipline_slug,
                        ],
                    ],
                ]);

                if ( ! empty( $product_ids ) ) {
                    $category_ids = wp_get_object_terms( $product_ids, 'product_cat', [ 'fields' => 'ids' ] );

                    if ( ! empty( $category_ids ) ) {
                        $taxonomy_filter = [ 'include' => $category_ids ];
                    } else {
                        return '<div class="eon-no-product-found">' . __( 'No product categories found for this discipline.', 'eon-customization' ) . '</div>';
                    }
                } else {
                    return '<div class="eon-no-product-found">' . __( 'No products found for this discipline.', 'eon-customization' ) . '</div>';
                }

                $category_count = count( $category_ids );
                $heading_html = sprintf(
                    '<div class="eon-discipline-category-heading-wrap">
                        <h2 class="eon-discipline-category-heading">%d %s %s <span>%s</span></h2>
                    </div>',
                    $category_count,
                    $category_count === 1 ? __( 'Product', 'eon-customization' ) : __( 'Products', 'eon-customization' ),
                    __( 'Found in', 'eon-customization' ),
                    esc_html( $discipline_term->name )
                );
            }
        }

        $args = array_merge( [
            'taxonomy'   => 'product_cat',
            'orderby'    => 'name',
            'hide_empty' => false,
            'parent'     => 0,
        ], $taxonomy_filter );

        if ( $atts['is_show_case'] === 'true' ) {
            $args['number'] = 4;
        }

        $product_categories = get_terms( $args );

        if ( empty( $product_categories ) || is_wp_error( $product_categories ) ) {
            return '<div class="eon-no-product-found">' . __( 'No categories found.', 'eon-customization' ) . '</div>';
        }

        ob_start();

        if ( file_exists( EON_TEMPLATES_DIR . 'category-listing/category-listing-template.php' ) ) {
            require EON_TEMPLATES_DIR . 'category-listing/category-listing-template.php';
        }

        return ob_get_clean();
    }

    /**
     * Outputs the Articles Listing section on product category pages.
     *
     * This shortcode shows the parent category banner, subcategories grid, filter sidebar, and
     * an article/product listing with sorting and AJAX load more.
     * The HTML structure is separated into a template file for cleaner code.
     *
     * Usage: [eon_articles_listing]
     *
     * @return string Rendered HTML.
     */
    public function eon_articles_listing_shortcode() {

        wp_enqueue_style(
            'font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css',
            [],
            '6.5.0'
        );

        $rand = rand( 999, 999999 );
        wp_enqueue_style( 'eon-category-listing-style', EON_ASSETS_URL . 'css/category-listing.css', [], $rand );

        ob_start();

        if ( file_exists( EON_TEMPLATES_DIR . 'category-listing/category-details.php' ) ) {
            require EON_TEMPLATES_DIR . 'category-listing/category-details.php';
        } else {
            echo '<p>' . __( 'No category selected.', 'eon-customization' ) . '</p>';
        }

        return ob_get_clean();
    }


    /**
     * Renders product articles listing grid with pagination.
     *
     * Used for displaying filtered WooCommerce products in a grid with quantity, proceed button,
     * and custom pagination.
     *
     * @param int $paged Current page number.
     * @param string $orderby Sorting order ('asc' or 'desc').
     * @param int $posts_per_page Number of items per page.
     * @param array $attribute_filters Taxonomy filter array.
     * @param int $term_id Product category term ID.
     * @return string Rendered HTML.
     */
    public function eon_render_articles( $paged = 1, $orderby = 'desc', $posts_per_page = 10, $attribute_filters = array(), $term_id = 0 ) {

        ob_start();

        $category_term_id = $term_id ? $term_id : ( get_queried_object() ? get_queried_object()->term_id : 0 );

        if ( ! $category_term_id ) {
            echo '<p>' . __( 'No category selected.', 'eon-customization' ) . '</p>';
            return ob_get_clean();
        }

        $tax_query = array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $category_term_id,
            )
        );

        if ( ! empty( $attribute_filters ) ) {
            $tax_query = array_merge( $tax_query, $attribute_filters );
        }

        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => $posts_per_page,
            'paged'          => $paged,
            'orderby'        => 'meta_value',
            'meta_key'       => '_sku',
            'order'          => $orderby,
            'tax_query'      => $tax_query,
        );

        $query = new WP_Query( $args );

        if ( file_exists( EON_TEMPLATES_DIR . 'category-listing/articles-render-template.php' ) ) {
            include EON_TEMPLATES_DIR . 'category-listing/articles-render-template.php';
        } else {
            echo '<p>' . __( 'Template not found.', 'eon-customization' ) . '</p>';
        }

        wp_reset_postdata();

        return ob_get_clean();
    }

    /**
     * AJAX callback to filter WooCommerce products by attributes and category.
     *
     * Accepts POST data for pagination, order, limit, category ID, and attributes.
     * Calls the eon_render_articles() method to output the filtered products.
     */
    public function eon_filter_products_callback() {

        $paged          = isset( $_POST['paged'] ) ? intval( $_POST['paged'] ) : 1;
        $orderby        = isset( $_POST['orderby'] ) ? sanitize_text_field( $_POST['orderby'] ) : 'desc';
        $posts_per_page = isset( $_POST['limit'] ) ? intval( $_POST['limit'] ) : 10;
        $term_id        = isset( $_POST['term_id'] ) ? intval( $_POST['term_id'] ) : 0;

        $attribute_filters = array();

        if ( isset( $_POST['attributes'] ) && is_array( $_POST['attributes'] ) ) {
            foreach ( $_POST['attributes'] as $taxonomy => $terms ) {
                if ( ! empty( $terms ) && taxonomy_exists( $taxonomy ) ) {
                    $attribute_filters[] = array(
                        'taxonomy' => sanitize_text_field( $taxonomy ),
                        'field'    => 'slug',
                        'terms'    => array_map( 'sanitize_text_field', $terms ),
                        'operator' => 'IN',
                    );
                }
            }
        }

        echo $this->eon_render_articles( $paged, $orderby, $posts_per_page, $attribute_filters, $term_id );

        wp_die();
    }

    /**
     * AJAX callback to load more WooCommerce subcategories dynamically.
     *
     * Accepts POST data for current page and parent category ID.
     * Returns next batch of subcategories as HTML and a flag if more exist.
     */
    public function eon_load_more_products_callback() {

        $page     = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
        $category = isset( $_POST['category'] ) ? intval( $_POST['category'] ) : 0;

        if ( ! $category ) {
            wp_send_json_error();
        }

        $per_page = 4;
        $offset   = ( $page - 1 ) * $per_page;

        $subcategories = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'parent'     => $category,
            'offset'     => $offset,
            'number'     => $per_page,
        ) );

        if ( empty( $subcategories ) || is_wp_error( $subcategories ) ) {
            wp_send_json_error();
        }

        ob_start();
        foreach ( $subcategories as $subcategory ) {
            $thumbnail_id = get_term_meta( $subcategory->term_id, 'thumbnail_id', true );
            $image_url    = wp_get_attachment_url( $thumbnail_id );
            $link         = get_term_link( $subcategory );
            ?>
            <div class="eon-category-card">
                <a href="<?php echo esc_url( $link ); ?>">
                    <img src="<?php echo esc_url( $image_url ? $image_url : wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr( $subcategory->name ); ?>" />
                    <h4><?php echo esc_html( $subcategory->name ); ?></h4>
                </a>
            </div>
        <?php 
        }
        $html = ob_get_clean();
        $total = wp_count_terms( array(
            'taxonomy'   => 'product_cat',
            'parent'     => $category,
            'hide_empty' => false,
        ) );

        $has_more = ( $offset + $per_page ) < intval( $total );

        wp_send_json_success( array(
            'html'     => $html,
            'has_more' => $has_more,
        ) );
    }

    /**
     * Adds a custom image upload field to the Add New Discipline taxonomy form.
     *
     * Outputs HTML for the media uploader.
     */
    public function eon_add_discipline_image_field() {
        ?>
        <div class="form-field term-group">
            <label for="eon_discipline_image_id"><?php _e( 'Image', 'eon-textdomain' ); ?></label>
            <input type="hidden" id="eon_discipline_image_id" name="eon_discipline_image_id" value="">
            <div id="eon_discipline_image_wrapper"></div>
            <p>
                <button type="button" class="button eon-upload-discipline-image-button"><?php echo __('Upload Image', 'eon-customization');?></button>
                <button type="button" class="button eon-remove-discipline-image-button"><?php echo __( 'Remove', 'eon-customization' );?></button>
            </p>
        </div>
        <?php
    }
    /**
     * Adds a custom image upload/edit field to the Edit Discipline taxonomy form.
     *
     * Outputs HTML for the media uploader with preview of existing image.
     *
     * @param WP_Term $term Current term object.
     * @param string  $taxonomy Taxonomy slug.
     */
    public function eon_edit_discipline_image_field( $term, $taxonomy ) {

        $image_id = get_term_meta( $term->term_id, 'eon_discipline_image_id', true );
        ?>
        <tr class="form-field term-group-wrap">
            <th scope="row"><label for="eon_discipline_image_id"><?php _e( 'Image', 'eon-textdomain' ); ?></label></th>
            <td>
                <input type="hidden" id="eon_discipline_image_id" name="eon_discipline_image_id" value="<?php echo esc_attr( $image_id ); ?>">
                <div id="eon_discipline_image_wrapper">
                    <?php if ( $image_id ) {
                        echo wp_get_attachment_image( $image_id, 'thumbnail' );
                    } ?>
                </div>
                <p>
                    <button type="button" class="button eon-upload-discipline-image-button"><?php echo __( 'Upload Image', 'eon-customization');?></button>
                    <button type="button" class="button eon-remove-discipline-image-button"><?php echo __('Remove','eon-customization');?></button>
                </p>
            </td>
        </tr>
        <?php
    }

    /**
     * Handles saving the custom discipline image field when a term is created or updated.
     *
     * @param int $term_id ID of the saved term.
     */
    public function eon_handle_discipline_term_save( $term_id ) {
        if ( ! empty( $_POST['eon_discipline_image_id'] ) ) {
            update_term_meta( $term_id, 'eon_discipline_image_id', absint( $_POST['eon_discipline_image_id'] ) );
        }
    }

    /**
     * Shortcode to display a grid of all disciplines with custom images.
     *
     * Enqueues the necessary CSS.
     * Returns HTML markup for the discipline grid.
     *
     * @return string HTML output.
     */
    public function eon_discipline_catalog_shortcode() {

        $rand = rand( 999, 999999 );
        wp_enqueue_style( 'eon-category-listing-style', EON_ASSETS_URL . 'css/category-listing.css', [], $rand );

        $terms = get_terms([
            'taxonomy' => 'pa_discipline',
            'hide_empty' => false,
        ]);

        if (empty($terms) || is_wp_error($terms)) {
            return '<div class="eon-no-product-found">No disciplines found.</div>';
        }

        ob_start();
        ?>
        <div class="eon-category-wrapper">
            <?php foreach ($terms as $term): 
                $image_id = get_term_meta($term->term_id, 'eon_discipline_image_id', true);
                $image_url = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : wc_placeholder_img_src();
                $discipline_url = add_query_arg('discipline', $term->slug, site_url('/product'));
            ?>
                <div class="eon-category-card">
                    <a href="<?php echo esc_url($discipline_url); ?>">
                        <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term->name); ?>">
                        <h4><?php echo esc_html($term->name); ?></h4>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        return ob_get_clean();
    }

}

EON_Customization::instance();