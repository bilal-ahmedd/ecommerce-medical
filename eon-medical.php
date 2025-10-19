<?php
/**
 * Plugin Name: EON Customization
 * Description: This plugin will add additonal customized features to the EON Medical.
 * Version: 1.0
 * Author: LDninjas
 * Author URI: ldninajs.com
 * Plugin URI: ldninjas.com
 * Text Domain: eon-customization
 */

if( ! defined( 'ABSPATH' ) ) exit;

/**
 * Eon Medical
 */
class EON_Medical {
    
    /**
     * @var version number
     */
    const VERSION = '1.0';

    /**
     * @var self
     */
    private static $instance = null;

    /**
     * @since 1.0
     * @return $this
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && ! ( self::$instance instanceof EON_Medical ) ) {
            self::$instance = new self;

            self::$instance->setup_constants();
            self::$instance->includes();
        }
        
        return self::$instance;
    }

    /**
     * Plugin Constants
    */
    private function setup_constants() {

        /**
         * Directory
        */
        define( 'EON_DIR',                        plugin_dir_path ( __FILE__ ) );
        define( 'EON_DIR_FILE',                   EON_DIR . basename ( __FILE__ ) );
        define( 'EON_INCLUDES_DIR',               trailingslashit ( EON_DIR . 'includes' ) );
        define( 'EON_SHORTCODES_DIR',             trailingslashit ( EON_INCLUDES_DIR . 'shortcodes' ) );
        define( 'EON_TEMPLATES_DIR',              trailingslashit ( EON_DIR . 'templates' ) );
        define( 'EON_BASE_DIR',                   plugin_basename(__FILE__));

        /**
         * URLs
        */
        define( 'EON_URL',                        trailingslashit ( plugins_url ( '', __FILE__ ) ) );
        define( 'EON_ASSETS_URL',                 trailingslashit ( EON_URL . 'assets' ) );
        
        /**
         * Plugin version
         */
        define( 'EON_VERSION', '1.0' );
    }

    /**
     * Plugin requiered files
     */
    public function includes() {

        if( file_exists( EON_INCLUDES_DIR.'/eon-customization.php' ) ) {
            require EON_INCLUDES_DIR.'/eon-customization.php';
        }
        if( file_exists( EON_INCLUDES_DIR.'/function.php' ) ) {
            require EON_INCLUDES_DIR.'/function.php';
        }
    }

    
}

function deactivate_plugin() {
    if ( !is_admin() ) {
        return;
    }
    
    if ( ! class_exists( 'WooCommerce' ) ) {
        deactivate_plugins ( plugin_basename ( __FILE__ ), true );
        $class = 'notice is-dismissible error';
        $message = __( 'Eon Medical required WooCommerce Plugin', 'eon-customization' );
        printf ( '<div id="message" class="%s"> <p>%s</p></div>', $class, $message );
    }
}

/**
 * @return bool
 */
function check_WooCommerce() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'deactivate_plugin' );
        return false;
    }

    return EON_Medical::instance();
}

add_action( 'plugins_loaded', 'check_WooCommerce' );

function eon_create_quote_table() {

    global $wpdb;
    $table_name = $wpdb->prefix . 'eon_medical_quotes';

    // Check if the table already exists
    if ( $wpdb->get_var( "SHOW TABLES LIKE '{$table_name}'" ) == $table_name ) {
        return; 
    }

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        product_id BIGINT(20) UNSIGNED NOT NULL,
        data_type VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        file_url TEXT NOT NULL,
        submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    dbDelta( $sql );
}
register_activation_hook( __FILE__, 'eon_create_quote_table' );


