<?php
/**
 * Plugin Name: Subito Student Portal
 * Plugin URI: https://subitoeducation.com
 * Description: A complete premium Student Portal system with multi-step registration, AJAX login, WP Simple Pay integration, and student dashboards.
 * Version: 1.0.0
 * Author: Subito Education
 * Author URI: https://subitoeducation.com
 * License: GPL2
 * Text Domain: subito-student-portal
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants.
define( 'SUBITO_PORTAL_VERSION', '1.0.0' );
define( 'SUBITO_PORTAL_PATH', plugin_dir_path( __FILE__ ) );
define( 'SUBITO_PORTAL_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main Subito Student Portal Class.
 */
class Subito_Student_Portal {

    /**
     * Instance of this class.
     * @var Subito_Student_Portal
     */
    private static $instance = null;

    /**
     * Get instance of the class.
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct() {
        // Register activation hook.
        register_activation_hook( __FILE__, array( $this, 'activate' ) );

        // Init hooks.
        add_action( 'init', array( $this, 'register_student_role' ) );
        add_action( 'init', array( $this, 'register_class_schedule_cpt' ) );

        // Notify student on new schedule creation
        add_action( 'save_post_class-schedule', array( $this, 'notify_student_on_new_schedule' ), 99, 3 );

        // Load dependencies.
        $this->load_dependencies();

        // Enqueue scripts and styles.
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

        // Add shortcodes.
        add_shortcode( 'student_portal', array( $this, 'render_student_portal' ) );
        add_shortcode( 'student_dashboard', array( $this, 'render_student_dashboard' ) );

        // Page templates registration & loading
        add_filter( 'theme_page_templates', array( $this, 'add_page_templates' ), 10, 3 );
        add_filter( 'template_include', array( $this, 'load_page_templates' ), 99 );

        // Security check for student pages.
        add_action( 'template_redirect', array( $this, 'enforce_dashboard_access' ) );

        // Customize default WordPress login and password recovery pages to match the Subito theme
        add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_custom_styles' ) );
        add_filter( 'login_headerurl', array( $this, 'custom_login_header_url' ) );
        add_filter( 'login_headertext', array( $this, 'custom_login_header_text' ) );

        // Admin structures.
        if ( is_admin() ) {
            add_action( 'admin_menu', array( $this, 'add_admin_menu_pages' ) );
        }

        // Redirect WooCommerce successful checkouts directly to student-portal Dashboard
        add_filter( 'woocommerce_get_checkout_order_received_url', array( $this, 'redirect_woo_checkout_to_dashboard' ), 99, 2 );

        // Filter WooCommerce account menu tabs to align with Subito dashboard needs
        add_filter( 'woocommerce_account_menu_items', array( $this, 'custom_woocommerce_account_menu_items' ), 999 );

        // Clean up WP Simple Pay scripts on WooCommerce checkout/cart/shop pages to avoid Stripe bundle collisions
        add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_simpay_on_woo_pages' ), 99999 );
        add_action( 'wp_print_scripts', array( $this, 'dequeue_simpay_on_woo_pages' ), 99999 );
        add_action( 'wp_print_footer_scripts', array( $this, 'dequeue_simpay_on_woo_pages' ), 99999 );

        // Hide reviews tab on single product page
        add_filter( 'woocommerce_product_tabs', array( $this, 'remove_woocommerce_reviews_tab' ), 9999 );

        // Customize related products columns and count
        add_filter( 'woocommerce_output_related_products_args', array( $this, 'customize_related_products_args' ), 9999 );

        // Clean script loader tags on WooCommerce pages to prevent double loading Stripe.js from Simpay
        add_filter( 'script_loader_tag', array( $this, 'clean_scripts_loader_tag_on_woo' ), 9999, 3 );
        add_filter( 'style_loader_tag', array( $this, 'clean_styles_loader_tag_on_woo' ), 9999, 4 );

        // Dynamically override WooCommerce Stripe settings to disable UPE/New Experience and force test mode
        add_filter( 'option_woocommerce_stripe_settings', array( $this, 'force_woocommerce_stripe_settings' ), 9999 );

        // Force classic shortcode checkout and cart content to bypass Gutenberg Blocks version mismatches
        add_filter( 'the_content', array( $this, 'force_classic_woocommerce_shortcodes_on_content' ), 9999 );
    }

    /**
     * Activation logic.
     */
    public function activate() {
        $this->register_student_role();
        $this->register_class_schedule_cpt();
        
        // Seed default schedules if none exist.
        $this->maybe_seed_schedules();

        flush_rewrite_rules();
    }

    /**
     * Register Custom Role: student.
     */
    public function register_student_role() {
        if ( ! get_role( 'student' ) ) {
            add_role(
                'student',
                __( 'Student', 'subito-student-portal' ),
                array(
                    'read'         => true,
                    'level_0'      => true,
                )
            );
        }
    }

    /**
     * Register Custom Post Type: class-schedule.
     */
    public function register_class_schedule_cpt() {
        $labels = array(
            'name'               => _x( 'Class Schedules', 'post type general name', 'subito-student-portal' ),
            'singular_name'      => _x( 'Class Schedule', 'post type singular name', 'subito-student-portal' ),
            'menu_name'          => _x( 'Class Schedules', 'admin menu', 'subito-student-portal' ),
            'all_items'          => __( 'All Schedules', 'subito-student-portal' ),
            'add_new_item'       => __( 'Add New Class Schedule', 'subito-student-portal' ),
            'edit_item'          => __( 'Edit Schedule', 'subito-student-portal' ),
            'new_item'           => __( 'New Schedule', 'subito-student-portal' ),
            'view_item'          => __( 'View Schedule', 'subito-student-portal' ),
            'search_items'       => __( 'Search Schedules', 'subito-student-portal' ),
            'not_found'          => __( 'No schedules found', 'subito-student-portal' ),
            'not_found_in_trash' => __( 'No schedules found in trash', 'subito-student-portal' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 25,
            'menu_icon'          => 'dashicons-calendar-alt',
            'supports'           => array( 'title' ),
        );

        register_post_type( 'class-schedule', $args );
    }

    /**
     * Seed class schedules on activation.
     */
    private function maybe_seed_schedules() {
        $existing = get_posts( array(
            'post_type'      => 'class-schedule',
            'posts_per_page' => 1,
        ) );

        if ( empty( $existing ) ) {
            // Seed a Piano Class.
            $piano_id = wp_insert_post( array(
                'post_title'  => 'Weekly Masterclass (Piano)',
                'post_status' => 'publish',
                'post_type'   => 'class-schedule',
            ) );
            add_post_meta( $piano_id, '_subito_plan_type', 'Piano Program' );
            add_post_meta( $piano_id, '_subito_class_date', date( 'Y-m-d', strtotime( '+2 days' ) ) );
            add_post_meta( $piano_id, '_subito_class_time', '15:00' );
            add_post_meta( $piano_id, '_subito_instructor', 'Prof. Marcus Vance' );
            add_post_meta( $piano_id, '_subito_join_url', 'https://zoom.us/j/piano-demo-link' );

            // Seed modern ACF custom fields
            add_post_meta( $piano_id, 'schedule_type', 'piano' );
            add_post_meta( $piano_id, 'class_date', date( 'Ymd', strtotime( '+2 days' ) ) );
            add_post_meta( $piano_id, 'class_time', '15:00' );
            add_post_meta( $piano_id, 'instructor_name', 'Prof. Marcus Vance' );
            add_post_meta( $piano_id, 'zoom_link', 'https://zoom.us/j/piano-demo-link' );

            // Seed a Private Lesson.
            $private_id = wp_insert_post( array(
                'post_title'  => 'Individual Music Coaching',
                'post_status' => 'publish',
                'post_type'   => 'class-schedule',
            ) );
            add_post_meta( $private_id, '_subito_plan_type', 'Private Lesson' );
            add_post_meta( $private_id, '_subito_class_date', date( 'Y-m-d', strtotime( '+1 day' ) ) );
            add_post_meta( $private_id, '_subito_class_time', '11:30' );
            add_post_meta( $private_id, '_subito_instructor', 'Sarah Jenkins, M.Mus.' );
            add_post_meta( $private_id, '_subito_join_url', 'https://zoom.us/j/private-demo-link' );

            // Seed modern ACF custom fields
            add_post_meta( $private_id, 'schedule_type', 'private' );
            add_post_meta( $private_id, 'class_date', date( 'Ymd', strtotime( '+1 day' ) ) );
            add_post_meta( $private_id, 'class_time', '11:30' );
            add_post_meta( $private_id, 'instructor_name', 'Sarah Jenkins, M.Mus.' );
            add_post_meta( $private_id, 'zoom_link', 'https://zoom.us/j/private-demo-link' );
        }
    }

    /**
     * Load PHP files.
     */
    private function load_dependencies() {
        require_once SUBITO_PORTAL_PATH . 'includes/class-subito-ajax.php';
    }

    /**
     * Enqueue CSS/JS on frontend.
     */
    public function enqueue_frontend_assets() {
        // Enqueue Google Fonts
        wp_enqueue_style( 'subito-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap', array(), null );

        // Enqueue Stylesheet
        wp_enqueue_style( 'subito-portal-css', SUBITO_PORTAL_URL . 'assets/css/portal.css', array(), SUBITO_PORTAL_VERSION );

        // Enqueue JS
        wp_enqueue_script( 'subito-portal-js', SUBITO_PORTAL_URL . 'assets/js/portal.js', array( 'jquery' ), SUBITO_PORTAL_VERSION, true );

        // Localize for AJAX calls
        $user_id = get_current_user_id();
        $is_logged_in = is_user_logged_in();
        $current_plan = '';
        $payment_status = '';
        if ( $is_logged_in ) {
            $current_plan = get_user_meta( $user_id, 'selected_plan', true );
            $payment_status = get_user_meta( $user_id, 'payment_status', true );
        }

        wp_localize_script( 'subito-portal-js', 'subito_portal_ajax', array(
            'ajax_url'       => admin_url( 'admin-ajax.php' ),
            'nonce'          => wp_create_nonce( 'subito_portal_nonce_action' ),
            'is_logged_in'   => $is_logged_in ? 1 : 0,
            'user_id'        => $is_logged_in ? $user_id : 0,
            'current_plan'   => $current_plan,
            'payment_status' => $payment_status,
        ) );
    }

    /**
     * Disable WP Simple Pay scripts on WooCommerce pages to prevent Stripe.js library collision.
     * WooCommerce Stripe payments require specific UPE properties/Stripe Basil+ bundle releases which can be hijacked by globally loaded Simpay Stripe.js instances.
     */
    public function dequeue_simpay_on_woo_pages() {
        $is_woo_page = false;
        if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_shop() || is_product() || is_account_page() ) ) {
            $is_woo_page = true;
        }
        // Fallback URI parsing for early hooks or block-based layouts
        if ( ! $is_woo_page && isset( $_SERVER['REQUEST_URI'] ) ) {
            $uri = $_SERVER['REQUEST_URI'];
            if ( false !== strpos( $uri, '/checkout' ) || false !== strpos( $uri, '/cart' ) || false !== strpos( $uri, '/shop' ) || false !== strpos( $uri, '/product' ) || false !== strpos( $uri, '/my-account' ) ) {
                $is_woo_page = true;
            }
        }

        if ( $is_woo_page ) {
            global $wp_scripts;
            if ( ! empty( $wp_scripts->queue ) ) {
                foreach ( $wp_scripts->queue as $handle ) {
                    // Deregister any scripts coming from Simpay or WP Simple Pay
                    if ( false !== strpos( $handle, 'simpay' ) || false !== strpos( $handle, 'simplepay' ) || false !== strpos( $handle, 'simple-pay' ) || false !== strpos( $handle, 'wpsimplepay' ) ) {
                        wp_dequeue_script( $handle );
                        wp_deregister_script( $handle );
                    }
                }
            }
            global $wp_styles;
            if ( ! empty( $wp_styles->queue ) ) {
                foreach ( $wp_styles->queue as $handle ) {
                    // Deregister any styles coming from Simpay or WP Simple Pay
                    if ( false !== strpos( $handle, 'simpay' ) || false !== strpos( $handle, 'simplepay' ) || false !== strpos( $handle, 'simple-pay' ) || false !== strpos( $handle, 'wpsimplepay' ) ) {
                        wp_dequeue_style( $handle );
                        wp_deregister_style( $handle );
                    }
                }
            }
        }
    }

    /**
     * Remove reviews tab on WooCommerce single product pages.
     */
    public function remove_woocommerce_reviews_tab( $tabs ) {
        if ( isset( $tabs['reviews'] ) ) {
            unset( $tabs['reviews'] );
        }
        return $tabs;
    }

    /**
     * Customize WooCommerce Related products query arguments to limit total count and display columns.
     */
    public function customize_related_products_args( $args ) {
        $args['posts_per_page'] = 3; // Limit to 3 items
        $args['columns']        = 3; // Render exactly in 3 columns
        return $args;
    }

    /**
     * Completely strip any Simpay or WP Simple Pay scripts on WooCommerce pages via HTML tag output filter.
     * This acts as an absolute backup to prevent double loading of Stripe.js libraries.
     */
    public function clean_scripts_loader_tag_on_woo( $tag, $handle, $src ) {
        $is_woo_page = false;
        if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_shop() || is_product() || is_account_page() ) ) {
            $is_woo_page = true;
        }
        // Fallback URI parsing for early hooks or block-based layouts
        if ( ! $is_woo_page && isset( $_SERVER['REQUEST_URI'] ) ) {
            $uri = $_SERVER['REQUEST_URI'];
            if ( false !== strpos( $uri, '/checkout' ) || false !== strpos( $uri, '/cart' ) || false !== strpos( $uri, '/shop' ) || false !== strpos( $uri, '/product' ) || false !== strpos( $uri, '/my-account' ) ) {
                $is_woo_page = true;
            }
        }

        if ( $is_woo_page ) {
            // Drop any WP Simple Pay scripts
            if ( false !== strpos( $src, 'simple-pay' ) || false !== strpos( $src, 'wpsimplepay' ) || false !== strpos( $src, 'simpay' ) ) {
                return ''; // Void the tag entirely
            }
            // Drop Stripe.js double loads (it must ONLY be loaded by WooCommerce Stripe Gateway)
            if ( false !== strpos( $src, 'js.stripe.com' ) ) {
                // Safe handles to keep from WC Stripe plugin
                $allowed_handles = array( 'woocommerce_stripe', 'woocommerce-stripe', 'wc-stripe-elements', 'stripe', 'stripe-js' );
                if ( ! in_array( $handle, $allowed_handles, true ) ) {
                    return ''; // Void any unauthorized double load
                }
            }
        }
        return $tag;
    }

    /**
     * Completely strip any Simpay or WP Simple Pay styles on WooCommerce pages via HTML tag output filter.
     */
    public function clean_styles_loader_tag_on_woo( $html, $handle, $href, $media ) {
        $is_woo_page = false;
        if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_shop() || is_product() || is_account_page() ) ) {
            $is_woo_page = true;
        }
        // Fallback URI parsing for early hooks or block-based layouts
        if ( ! $is_woo_page && isset( $_SERVER['REQUEST_URI'] ) ) {
            $uri = $_SERVER['REQUEST_URI'];
            if ( false !== strpos( $uri, '/checkout' ) || false !== strpos( $uri, '/cart' ) || false !== strpos( $uri, '/shop' ) || false !== strpos( $uri, '/product' ) || false !== strpos( $uri, '/my-account' ) ) {
                $is_woo_page = true;
            }
        }

        if ( $is_woo_page ) {
            if ( false !== strpos( $href, 'simple-pay' ) || false !== strpos( $href, 'wpsimplepay' ) || false !== strpos( $href, 'simpay' ) ) {
                return ''; // Void the tag entirely
            }
        }
        return $html;
    }

    /**
     * Enqueue Admin Assets.
     */
    public function enqueue_admin_assets() {
        wp_enqueue_style( 'subito-portal-admin-css', SUBITO_PORTAL_URL . 'assets/css/admin.css', array(), SUBITO_PORTAL_VERSION );
    }

    /**
     * Shortcode [student_portal]
     */
    public function render_student_portal() {
        if ( is_user_logged_in() && current_user_can( 'student' ) ) {
            $user_id = get_current_user_id();
            $payment_status = get_user_meta( $user_id, 'payment_status', true );
            $is_payment_retry = isset( $_GET['payment_retry'] ) && $_GET['payment_retry'] === 'true';

            if ( $payment_status === 'paid' && ! $is_payment_retry ) {
                // If already logged in student and paid, redirect to dashboard or show dashboard link.
                $dashboard_url = site_url( '/student-dashboard/' );
                return sprintf(
                    '<div class="subito-portal-container" style="min-height: auto !important; padding: 40px 16px !important;">
                        <div class="subito-auth-card" style="display: flex !important; flex-direction: column !important; align-items: center !important; text-align: center !important; justify-content: center !important; padding: 48px !important; max-width: 500px !important; margin: 0 auto !important; box-shadow: var(--subito-shadow) !important; border-radius: var(--subito-radius-lg) !important;">
                            <h2 style="font-family: \'Poppins\', sans-serif !important; font-weight: 600 !important; font-size: 24px !important; color: #021B31 !important; margin: 0 0 12px 0 !important; text-align: center !important; width: 100%% !important; display: block !important;">Already Logged In</h2>
                            <p style="margin: 0 0 24px 0 !important; color: #5b6b78 !important; text-align: center !important; font-size: 15px !important; max-width: 100%% !important; line-height: 1.6 !important; font-family: \'Inter\', sans-serif !important;">You are currently logged in as a student.</p>
                            <a href="%s" class="subito-btn-primary" style="display: inline-flex !important; align-items: center !important; justify-content: center !important; text-decoration: none !important; width: 100%% !important; max-width: 280px !important; text-align: center !important; color: #ffffff !important; margin: 0 auto !important; padding: 14px 28px !important; font-weight: 600 !important; border-radius: 12px !important; box-shadow: 0 4px 12px rgba(2,27,49,0.15) !important;">Go to Dashboard</a>
                        </div>
                    </div>',
                    esc_url( $dashboard_url )
                );
            }
        }

        ob_start();
        include SUBITO_PORTAL_PATH . 'templates/portal.php';
        return ob_get_clean();
    }

    /**
     * Shortcode [student_dashboard]
     */
    public function render_student_dashboard() {
        ob_start();
        include SUBITO_PORTAL_PATH . 'templates/dashboard.php';
        return ob_get_clean();
    }

    /**
     * Security check page redirects.
     */
    public function enforce_dashboard_access() {
        global $post;

        if ( ! is_a( $post, 'WP_Post' ) ) {
            return;
        }

        // Check if the current page contains our [student_dashboard] shortcode.
        if ( has_shortcode( $post->post_content, 'student_dashboard' ) ) {
            if ( ! is_user_logged_in() ) {
                // If not logged in, wait for action or show login button/portal redirect.
                return;
            }

            $user = wp_get_current_user();
            if ( ! in_array( 'student', (array) $user->roles ) && ! in_array( 'administrator', (array) $user->roles ) ) {
                wp_logout();
                wp_redirect( site_url( '/student-portal/?error=access_denied' ) );
                exit;
            }
        }
    }

    /**
     * Create WordPress admin menu page.
     */
    public function add_admin_menu_pages() {
        add_menu_page(
            __( 'Student Manager', 'subito-student-portal' ),
            __( 'Student Manager', 'subito-student-portal' ),
            'manage_options',
            'subito-student-manager',
            array( $this, 'render_admin_manager_page' ),
            'dashicons-groups',
            26
        );

        add_submenu_page(
            'subito-student-manager',
            __( 'Student Roster', 'subito-student-portal' ),
            __( 'Student Roster', 'subito-student-portal' ),
            'manage_options',
            'subito-student-manager',
            array( $this, 'render_admin_manager_page' )
        );

        add_submenu_page(
            'subito-student-manager',
            __( 'Registration Leads', 'subito-student-portal' ),
            __( 'Registration Leads', 'subito-student-portal' ),
            'manage_options',
            'subito-leads-manager',
            array( $this, 'render_admin_leads_page' )
        );

        add_submenu_page(
            'subito-student-manager',
            __( 'HubSpot Integration', 'subito-student-portal' ),
            __( 'HubSpot Integration', 'subito-student-portal' ),
            'manage_options',
            'subito-form-builder',
            array( $this, 'render_admin_form_builder_page' )
        );
    }

    /**
     * Get default form fields configuration.
     */
    public static function get_default_form_fields() {
        return array(
            array(
                'key'              => 'fullname',
                'type'             => 'text',
                'label'            => 'Full Name',
                'placeholder'      => 'Enter your full name',
                'required'         => true,
                'hubspot_property' => 'firstname',
            ),
            array(
                'key'              => 'email',
                'type'             => 'email',
                'label'            => 'Email Address',
                'placeholder'      => 'Enter your email address',
                'required'         => true,
                'hubspot_property' => 'email',
            ),
            array(
                'key'              => 'phone',
                'type'             => 'tel',
                'label'            => 'Phone Number',
                'placeholder'      => 'Enter your phone number',
                'required'         => false,
                'hubspot_property' => 'phone',
            ),
            array(
                'key'              => 'address',
                'type'             => 'text',
                'label'            => 'Address',
                'placeholder'      => 'Enter your address',
                'required'         => false,
                'hubspot_property' => 'address',
            ),
        );
    }

    /**
     * Render the admin management screen.
     */
    public function render_admin_manager_page() {
        // Query users with student role.
        $student_query = new WP_User_Query( array(
            'role' => 'student',
        ) );
        $students = $student_query->get_results();

        // Process status update requests via Admin.
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'toggle_payment_status' && isset( $_GET['student_id'] ) ) {
            check_admin_referer( 'subito_toggle_payment_nonce' );
            $student_id = intval( $_GET['student_id'] );
            $current_status = get_user_meta( $student_id, 'payment_status', true );
            
            if ( $current_status === 'paid' ) {
                echo '<div class="notice notice-error is-dismissible"><p>Error: This student has already paid and their status is locked. It cannot be changed back.</p></div>';
            } else {
                update_user_meta( $student_id, 'payment_status', 'paid' );
                update_user_meta( $student_id, 'payment_date', current_time( 'mysql' ) );
                echo '<div class="notice notice-success is-dismissible"><p>Student status has been successfully updated to Paid and is now locked.</p></div>';
            }
            
            // Refetch students.
            $student_query = new WP_User_Query( array( 'role' => 'student' ) );
            $students = $student_query->get_results();
        }

        // Process reset password requests via Admin.
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'reset_password' && isset( $_GET['student_id'] ) ) {
            check_admin_referer( 'subito_reset_pwd_nonce' );
            $student_id = intval( $_GET['student_id'] );
            $student_user = get_userdata( $student_id );
            
            if ( $student_user ) {
                $temp_password = wp_generate_password( 12, false );
                wp_update_user( array(
                    'ID'        => $student_id,
                    'user_pass' => $temp_password,
                ) );
                
                // Show a gorgeous notice for the administrator.
                echo '<div class="notice notice-success is-dismissible" style="padding: 18px; border-left-color: #167e43 !important; background: #f0f7f4 !important; border-radius: 8px; margin-bottom: 24px;">';
                echo '<p style="font-size: 15px; margin: 0 0 10px 0; color: #167e43; font-weight: 500;"><strong>✓ Success!</strong> Password for student <strong>' . esc_html( $student_user->display_name ) . '</strong> (' . esc_html( $student_user->user_email ) . ') has been successfully reset.</p>';
                echo '<div style="background: #ffffff; border: 1.5px solid #d3ebd8; padding: 14px; border-radius: 6px; display: inline-flex; align-items: center; gap: 12px; margin: 8px 0;">';
                echo '<span style="font-size: 13px; font-weight:600; color: #5b6b78; text-transform: uppercase; letter-spacing: 0.5px;">Temporary Password:</span>';
                echo '<code style="font-family: \'JetBrains Mono\', monospace; font-size: 16px; font-weight: bold; color: #e0495b; background: #fff5f6; padding: 4px 10px; border-radius: 4px; border: 1px solid rgba(224, 73, 91, 0.15);">' . esc_html( $temp_password ) . '</code>';
                echo '</div>';
                echo '<p style="font-size: 13px; color: #5b6b78; margin: 8px 0 0 0;">Please copy this password and share it directly with the student via text, messaging, or phone call if they are experiencing trouble receiving emails.</p>';
                echo '</div>';
            } else {
                echo '<div class="notice notice-error is-dismissible"><p>Error: Student not found.</p></div>';
            }
            
            // Refetch students.
            $student_query = new WP_User_Query( array( 'role' => 'student' ) );
            $students = $student_query->get_results();
        }

        ?>
        <div class="wrap" style="max-width: 1200px; margin-top: 30px; font-family: 'Inter', sans-serif;">
            <h1 style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #021B31; margin-bottom: 24px;">Subito Student Manager</h1>
            
            <table class="wp-list-table widefat fixed striped table-view-list" style="border-radius: 8px; overflow: hidden; border:1px solid #e4e9ee;">
                <thead>
                    <tr style="background-color: #021B31; color: #fff;">
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Student Name</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Email</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Selected Plan</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Disciplines</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Registration Details</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Payment Status</strong></td>
                        <td class="manage-column" style="color: #fff; font-weight: 600; padding: 14px;"><strong>Action</strong></td>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $students ) ) : ?>
                        <?php foreach ( $students as $student ) : 
                            $discipline = get_user_meta( $student->ID, 'discipline', true );
                            $selected_plan = get_user_meta( $student->ID, 'selected_plan', true );
                            $payment_status = get_user_meta( $student->ID, 'payment_status', true );
                            $registration_date = get_user_meta( $student->ID, 'registration_date', true );
                            
                            $formatted_discipline = is_array($discipline) ? implode(', ', $discipline) : $discipline;
                        ?>
                            <tr>
                                <td style="padding: 14px; vertical-align: middle;"><strong><?php echo esc_html( $student->display_name ); ?></strong></td>
                                <td style="padding: 14px; vertical-align: middle;"><?php echo esc_html( $student->user_email ); ?></td>
                                <td style="padding: 14px; vertical-align: middle;"><span style="color: #09385B; font-weight: 600;"><?php echo esc_html( $selected_plan ); ?></span></td>
                                <td style="padding: 14px; vertical-align: middle;"><?php echo esc_html( $formatted_discipline ); ?></td>
                                <td style="padding: 14px; vertical-align: middle; font-size: 12px; line-height: 1.4;">
                                    <?php 
                                    $form_fields = get_option( 'subito_portal_form_fields', self::get_default_form_fields() );
                                    foreach ( $form_fields as $field ) {
                                        if ( in_array( $field['key'], array( 'fullname', 'email' ) ) ) {
                                            continue;
                                        }
                                        $val = get_user_meta( $student->ID, $field['key'], true );
                                        if ( is_array( $val ) ) {
                                            $val = implode( ', ', $val );
                                        }
                                        if ( ! empty( $val ) ) {
                                            echo '<strong>' . esc_html( $field['label'] ) . ':</strong> ' . esc_html( $val ) . '<br>';
                                        }
                                    }
                                    ?>
                                    <strong>Registered:</strong> <?php echo esc_html( $registration_date ); ?>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <?php if ( $payment_status === 'paid' ) : ?>
                                        <span style="background-color: #e6f6ee; color: #167e43; padding: 5px 12px; border-radius: 100px; font-weight: 600; font-size: 11px; display: inline-block;">Paid</span>
                                    <?php else : ?>
                                        <span style="background-color: #fdf3f4; color: #e0495b; padding: 5px 12px; border-radius: 100px; font-weight: 600; font-size: 11px; display: inline-block;">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                        <?php if ( $payment_status === 'paid' ) : ?>
                                            <span style="color: #167e43; background-color: #e6f6ee; border: 1px solid rgba(22, 126, 67, 0.15); display: inline-flex; align-items: center; gap: 4px; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600;">
                                                <span class="dashicons dashicons-lock" style="font-size: 15px; width: 15px; height: 15px; margin: 0;"></span> Paid & Locked
                                            </span>
                                        <?php else : ?>
                                            <a class="button button-primary" style="background: #09385B; border-color: #09385B; color: #fff; text-shadow: none; font-weight: 600; padding: 5px 12px; border-radius: 6px; box-shadow: 0 2px 4px rgba(9,56,91,0.15);" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=subito-student-manager&action=toggle_payment_status&student_id=' . $student->ID ), 'subito_toggle_payment_nonce' ) ); ?>">
                                                Mark as Paid
                                            </a>
                                        <?php endif; ?>

                                        <a class="button button-secondary" style="border-radius: 6px; font-weight: 600; padding: 5px 12px; display: inline-flex; align-items: center; gap: 4px;" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=subito-student-manager&action=reset_password&student_id=' . $student->ID ), 'subito_reset_pwd_nonce' ) ); ?>" onclick="return confirm('Are you sure you want to reset the login password for <?php echo esc_js( $student->display_name ); ?>?');">
                                            <span class="dashicons dashicons-admin-network" style="font-size: 15px; width: 15px; height: 15px; margin: 0;"></span> Reset Password
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="7" style="padding: 24px; text-align: center; color: #5b6b78;">No registered students found in WordPress CRM database.</td>
                            <input type="hidden">
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Render the admin Leads Manager screen.
     */
    public function render_admin_leads_page() {
        // Safe require for user actions
        require_once( ABSPATH . 'wp-admin/includes/user.php' );

        // Process deletion request
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'delete_lead' && isset( $_GET['lead_id'] ) ) {
            check_admin_referer( 'subito_delete_lead_nonce' );
            $lead_id = intval( $_GET['lead_id'] );
            
            if ( wp_delete_user( $lead_id ) ) {
                echo '<div class="notice notice-success is-dismissible" style="padding: 12px; margin-top:20px; border-radius: 6px;"><p><strong>✓ Success!</strong> Registration lead successfully removed from the database.</p></div>';
            } else {
                echo '<div class="notice notice-error is-dismissible" style="padding: 12px; margin-top:20px; border-radius: 6px;"><p><strong>✕ Error:</strong> Could not delete this lead.</p></div>';
            }
        }

        // Process payment toggle request
        if ( isset( $_GET['action'] ) && $_GET['action'] === 'mark_paid' && isset( $_GET['lead_id'] ) ) {
            check_admin_referer( 'subito_mark_paid_nonce' );
            $lead_id = intval( $_GET['lead_id'] );
            
            update_user_meta( $lead_id, 'payment_status', 'paid' );
            update_user_meta( $lead_id, 'payment_date', current_time( 'mysql' ) );
            echo '<div class="notice notice-success is-dismissible" style="padding: 12px; margin-top:20px; border-radius: 6px;"><p><strong>✓ Success!</strong> Lead marked as Paid and converted to an active student roster member.</p></div>';
        }

        // Search and filter parameters
        $search_query = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
        $status_filter = isset( $_GET['status_filter'] ) ? sanitize_key( $_GET['status_filter'] ) : 'all';

        // Query all students for statistics compiling
        $all_students_query = new WP_User_Query( array(
            'role' => 'student',
        ) );
        $all_students = $all_students_query->get_results();

        $total_leads_count = count( $all_students );
        $converted_count = 0;
        $unconverted_count = 0;

        foreach ( $all_students as $student ) {
            $payment_status = get_user_meta( $student->ID, 'payment_status', true );
            if ( $payment_status === 'paid' ) {
                $converted_count++;
            } else {
                $unconverted_count++;
            }
        }

        $conversion_rate = $total_leads_count > 0 ? round( ($converted_count / $total_leads_count) * 100, 1 ) : 0;

        // Query filtered student leads
        $args = array(
            'role'    => 'student',
            'orderby' => 'ID',
            'order'   => 'DESC',
        );

        if ( ! empty( $search_query ) ) {
            $args['search'] = '*' . $search_query . '*';
            $args['search_columns'] = array( 'user_login', 'user_email', 'display_name' );
        }

        $filtered_query = new WP_User_Query( $args );
        $raw_leads = $filtered_query->get_results();

        $leads = array();
        foreach ( $raw_leads as $lead ) {
            $payment_status = get_user_meta( $lead->ID, 'payment_status', true );
            
            if ( $status_filter === 'pending' && $payment_status === 'paid' ) {
                continue;
            }
            if ( $status_filter === 'paid' && $payment_status !== 'paid' ) {
                continue;
            }
            
            $leads[] = $lead;
        }

        ?>
        <div class="wrap" style="max-width: 1200px; margin-top: 30px; font-family: 'Inter', sans-serif;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h1 style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #021B31; margin: 0; font-size: 28px;">Registration Leads & Funnel</h1>
                    <p style="color: #5b6b78; margin: 4px 0 0 0; font-size: 14px;">Monitor student sign-ups, conversion status, and real-time backend sync records.</p>
                </div>
                
                <div style="display: flex; gap: 10px; align-items: center;">
                    <span style="font-size: 13px; color: #5b6b78; border-right: 1px solid #cbd5e1; padding-right: 12px; margin-right: 2px;">CRM INTEGRATION STATE:</span>
                    <span style="background-color: #e6f6ee; color: #167e43; font-weight: 600; padding: 6px 14px; border-radius: 100px; font-size: 12px; border: 1px solid rgba(22, 126, 67, 0.15); display: inline-flex; align-items: center; gap: 6px;">
                        <span style="width: 8px; height: 8px; background-color: #88c057; border-radius: 50%; display: inline-block;"></span> Active HubSpot Sync
                    </span>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 30px;">
                <!-- Card 1 -->
                <div style="background: #ffffff; border: 1px solid rgba(2, 27, 49, 0.08); border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #5b6b78; font-weight: 600; margin-bottom: 6px;">Total Registered Leads</div>
                    <div style="font-size: 28px; font-weight: 700; color: #021B31; line-height: 1.1; font-family: 'Poppins', sans-serif;">
                        <?php echo esc_html( $total_leads_count ); ?>
                    </div>
                    <div style="font-size: 11px; margin-top: 8px; color: #021B31; opacity: 0.6;">All historical sign-ups</div>
                </div>

                <!-- Card 2 -->
                <div style="background: #ffffff; border: 1px solid rgba(2, 27, 49, 0.08); border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border-left: 4px solid #e0495b;">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #5b6b78; font-weight: 600; margin-bottom: 6px;">Prospects (Unconverted)</div>
                    <div style="font-size: 28px; font-weight: 700; color: #e0495b; line-height: 1.1; font-family: 'Poppins', sans-serif;">
                        <?php echo esc_html( $unconverted_count ); ?>
                    </div>
                    <div style="font-size: 11px; margin-top: 8px; color: #5b6b78;">Completed registration, pending payment</div>
                </div>

                <!-- Card 3 -->
                <div style="background: #ffffff; border: 1px solid rgba(2, 27, 49, 0.08); border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); border-left: 4px solid #88c057;">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #5b6b78; font-weight: 600; margin-bottom: 6px;">Active Students (Converted)</div>
                    <div style="font-size: 28px; font-weight: 700; color: #167e43; line-height: 1.1; font-family: 'Poppins', sans-serif;">
                        <?php echo esc_html( $converted_count ); ?>
                    </div>
                    <div style="font-size: 11px; margin-top: 8px; color: #5b6b78;">Purchased active training package</div>
                </div>

                <!-- Card 4 -->
                <div style="background: #021B31; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); color: #ffffff;">
                    <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: rgba(255,255,255,0.7); font-weight: 600; margin-bottom: 6px;">Portal Conversion Rate</div>
                    <div style="font-size: 28px; font-weight: 700; color: #88c057; line-height: 1.1; font-family: 'Poppins', sans-serif;">
                        <?php echo esc_html( $conversion_rate ); ?>%
                    </div>
                    <div style="font-size: 11px; margin-top: 8px; color: rgba(255,255,255,0.5);">Calculated from total registrations</div>
                </div>
            </div>

            <!-- Table Navigation & Filters Toolbar -->
            <div style="background: #ffffff; border: 1px solid rgba(2, 27, 49, 0.08); border-radius: 8px 8px 0 0; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; border-bottom: none;">
                <!-- Filter Tabs -->
                <div style="display: flex; gap: 6px; background: #eef1f4; padding: 4px; border-radius: 8px;">
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=subito-leads-manager&status_filter=all' . ( ! empty( $search_query ) ? '&s=' . urlencode( $search_query ) : '' ) ) ); ?>" 
                       style="padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.15s ease; <?php echo $status_filter === 'all' ? 'background: #021B31; color: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);' : 'color: #5b6b78;'; ?>">
                        All Leads (<?php echo count($raw_leads); ?>)
                    </a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=subito-leads-manager&status_filter=pending' . ( ! empty( $search_query ) ? '&s=' . urlencode( $search_query ) : '' ) ) ); ?>" 
                       style="padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.15s ease; <?php echo $status_filter === 'pending' ? 'background: #021B31; color: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);' : 'color: #5b6b78;'; ?>">
                        Prospects Only
                    </a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=subito-leads-manager&status_filter=paid' . ( ! empty( $search_query ) ? '&s=' . urlencode( $search_query ) : '' ) ) ); ?>" 
                       style="padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.15s ease; <?php echo $status_filter === 'paid' ? 'background: #021B31; color: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);' : 'color: #5b6b78;'; ?>">
                        Converted Only
                    </a>
                </div>

                <!-- Live Search Form -->
                <form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" style="display: flex; gap: 8px; margin: 0; align-items: center;">
                    <input type="hidden" name="page" value="subito-leads-manager">
                    <input type="hidden" name="status_filter" value="<?php echo esc_attr( $status_filter ); ?>">
                    <input type="text" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="Search by name or email..." 
                           style="padding: 8px 12px; font-size: 13px; border: 1.5px solid #cbd5e1; border-radius: 6px; width: 220px; outline: none; line-height: 1;">
                    <button type="submit" class="button" style="height: auto; padding: 7px 14px; border-radius: 6px; font-weight: 600; font-size: 13px; background: #021B31; border-color: #021B31; color: #fff; text-shadow: none;">
                        Search
                    </button>
                    <?php if ( ! empty( $search_query ) ) : ?>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=subito-leads-manager&status_filter=' . $status_filter ) ); ?>" style="font-size: 13px; color: #e0495b; text-decoration: none; margin-left: 4px; font-weight: 600;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Leads List Table -->
            <table class="wp-list-table widefat fixed striped table-view-list" style="border-radius: 0 0 8px 8px; overflow: hidden; border:1px solid #e4e9ee; margin-top: 0;">
                <thead>
                    <tr style="background-color: #021B31; color: #fff;">
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 15%;"><strong>Lead Contact</strong></th>
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 17%;"><strong>Email Address</strong></th>
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 14%;"><strong>Target Program</strong></th>
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 12%;"><strong>Registered Time</strong></th>
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 12%;"><strong>Funnel Stage</strong></th>
                        <th class="manage-column" style="color: #fff; font-weight: 600; padding: 14px; width: 30%;"><strong>Action Options</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $leads ) ) : ?>
                        <?php foreach ( $leads as $lead ) : 
                            $discipline = get_user_meta( $lead->ID, 'discipline', true );
                            $selected_plan = get_user_meta( $lead->ID, 'selected_plan', true );
                            $payment_status = get_user_meta( $lead->ID, 'payment_status', true );
                            $registration_date = get_user_meta( $lead->ID, 'registration_date', true );
                            $phone = get_user_meta( $lead->ID, 'phone', true );
                            
                            $formatted_discipline = is_array($discipline) ? implode(', ', $discipline) : $discipline;
                        ?>
                            <tr>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <strong style="color: #021B31; font-size: 14px;"><?php echo esc_html( $lead->display_name ); ?></strong>
                                    <?php if ( ! empty( $phone ) ) : ?>
                                        <div style="font-size: 11px; color: #5b6b78; margin-top: 3px; display: inline-flex; align-items: center; gap: 4px;">
                                            <span class="dashicons dashicons-phone" style="font-size: 12px; width: 12px; height: 12px; margin: 0;"></span> <?php echo esc_html( $phone ); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <span style="font-family: monospace; font-size: 13.5px;"><?php echo esc_html( $lead->user_email ); ?></span>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <div style="font-weight: 600; color: #09385B; font-size: 13px;"><?php echo esc_html( $selected_plan ); ?></div>
                                    <?php if ( ! empty( $formatted_discipline ) ) : ?>
                                        <div style="font-size: 11px; color: #5b6b78; margin-top: 2px; font-weight: 500; font-style: italic;">
                                            Focus: <?php echo esc_html( $formatted_discipline ); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 14px; vertical-align: middle; font-size: 12px; color: #5b6b78;">
                                    <strong><?php echo esc_html( date( 'M d, Y', strtotime( $registration_date ) ) ); ?></strong>
                                    <div style="font-size: 10px; opacity: 0.8; margin-top: 2px;"><?php echo esc_html( date( 'g:i A', strtotime( $registration_date ) ) ); ?></div>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <?php if ( $payment_status === 'paid' ) : ?>
                                        <span style="background-color: #e6f6ee; color: #167e43; border: 1px solid rgba(22,126,67,0.15); padding: 5px 12px; border-radius: 100px; font-weight: 600; font-size: 11px; display: inline-flex; align-items: center; gap: 4px;">
                                            <span style="width: 6px; height: 6px; background-color: #167e43; border-radius: 50%;"></span> Converted
                                        </span>
                                    <?php else : ?>
                                        <span style="background-color: #fff3f4; color: #e0495b; border: 1px solid rgba(224,73,91,0.15); padding: 5px 11px; border-radius: 100px; font-weight: 600; font-size: 11px; display: inline-flex; align-items: center; gap: 4px;">
                                            <span style="width: 6px; height: 6px; background-color: #e0495b; border-radius: 50%;"></span> Prospect Lead
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 14px; vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                        <?php if ( $payment_status !== 'paid' ) : ?>
                                            <a class="button button-small" 
                                               style="background: #167e43; border-color: #167e43; color: #fff; text-shadow: none; font-weight: 600; border-radius: 4px; padding: 4px 10px; font-size: 11px; outline: none; box-shadow: none; display: inline-flex; align-items: center; min-height: 24px; vertical-align: middle; white-space: nowrap;" 
                                               href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=subito-leads-manager&action=mark_paid&lead_id=' . $lead->ID . '&status_filter=' . $status_filter . ( ! empty( $search_query ) ? '&s=' . urlencode( $search_query ) : '' ) ), 'subito_mark_paid_nonce' ) ); ?>"
                                               onclick="return confirm('Would you like to manually convert this prospect to Paid student Roster? This locks their checkout state.');">
                                                Convert to Paid
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a class="button button-small button-link-delete" 
                                           style="color: #e0495b; text-decoration: none; font-weight: 600; border-radius: 4px; padding: 4px 10px; font-size: 11px; border: 1px solid rgba(224,73,91,0.15); background: #fff5f6; display: inline-flex; align-items: center; min-height: 24px; vertical-align: middle; box-shadow: none; white-space: nowrap;" 
                                           href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=subito-leads-manager&action=delete_lead&lead_id=' . $lead->ID . '&status_filter=' . $status_filter . ( ! empty( $search_query ) ? '&s=' . urlencode( $search_query ) : '' ) ), 'subito_delete_lead_nonce' ) ); ?>"
                                           onclick="return confirm('Are you sure you want to permanently delete this Lead from the database? This is IRREVERSIBLE.');">
                                            Delete Lead
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" style="padding: 30px; text-align: center; color: #5b6b78; font-size: 14px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">📋</div>
                                No matching registered student leads found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Render the admin HubSpot Integration screen.
     */
    public function render_admin_form_builder_page() {
        // Save form submission
        if ( isset( $_POST['subito_save_builder_settings'] ) ) {
            check_admin_referer( 'subito_save_builder_settings_action', 'subito_builder_nonce' );

            // Save HubSpot Credentials
            $hubspot_enabled = isset( $_POST['subito_hubspot_enabled'] ) ? 1 : 0;
            $hubspot_portal_id = isset( $_POST['subito_hubspot_portal_id'] ) ? sanitize_text_field( $_POST['subito_hubspot_portal_id'] ) : '';
            $hubspot_form_id = isset( $_POST['subito_hubspot_form_id'] ) ? sanitize_text_field( $_POST['subito_hubspot_form_id'] ) : '';

            update_option( 'subito_hubspot_enabled', $hubspot_enabled );
            update_option( 'subito_hubspot_portal_id', $hubspot_portal_id );
            update_option( 'subito_hubspot_form_id', $hubspot_form_id );

            echo '<div class="notice notice-success is-dismissible" style="padding: 12px; margin-top:20px; border-radius: 6px;"><p><strong>' . esc_html__( 'HubSpot integration settings successfully saved!', 'subito-student-portal' ) . '</strong></p></div>';
        }

        $hubspot_enabled = get_option( 'subito_hubspot_enabled', 0 );
        $hubspot_portal_id = get_option( 'subito_hubspot_portal_id', '' );
        $hubspot_form_id = get_option( 'subito_hubspot_form_id', '' );
        ?>
        <div class="wrap" style="max-width: 800px; margin-top: 30px; font-family: 'Inter', sans-serif;">
            <h1 style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #021B31; margin-bottom: 24px;">HubSpot CRM Integration</h1>
            
            <form method="POST" id="subito-builder-form">
                <?php wp_nonce_field( 'subito_save_builder_settings_action', 'subito_builder_nonce' ); ?>
                <input type="hidden" name="subito_save_builder_settings" value="1">

                <div style="background: #ffffff; border: 1px solid #e4e9ee; border-radius: 12px; padding: 32px; box-shadow: 0 4px 12px rgba(2,27,49,0.03); margin-bottom: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
                        <h2 style="font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 600; color: #021B31; margin: 0;">Connect Student Registration with HubSpot</h2>
                        
                        <div class="hubspot-sync-status-badge-connected" style="display: <?php echo $hubspot_enabled ? 'inline-flex' : 'none'; ?>; background-color: #e6f6ee; color: #167e43; border: 1px solid rgba(22,126,67,0.15); border-radius: 100px; padding: 6px 14px; font-size: 12px; font-weight: 600; align-items: center; gap: 6px;">
                            <span style="width: 8px; height: 8px; background-color: #167e43; border-radius: 50%; display: inline-block;"></span> HubSpot Sync: Connected
                        </div>
                        <div class="hubspot-sync-status-badge-disconnected" style="display: <?php echo ! $hubspot_enabled ? 'inline-flex' : 'none'; ?>; background-color: #fff3f4; color: #e0495b; border: 1px solid rgba(224,73,91,0.15); border-radius: 100px; padding: 6px 14px; font-size: 12px; font-weight: 600; align-items: center; gap: 6px;">
                            <span style="width: 8px; height: 8px; background-color: #e0495b; border-radius: 50%; display: inline-block;"></span> HubSpot Sync: Disconnected
                        </div>
                    </div>
                    <p style="color: #5b6b78; font-size: 14px; margin-bottom: 24px; line-height: 1.5;">Configure direct, ad-blocker immune integration with HubSpot CRM using the standard HubSpot Forms API submission. Student details sync instantly upon successful account registration.</p>

                    <!-- ENABLE TOGGLE -->
                    <div style="display: flex; align-items: center; gap: 12px; background: #f8fafc; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                        <input type="checkbox" name="subito_hubspot_enabled" id="subito_hubspot_enabled" value="1" <?php checked( $hubspot_enabled, 1 ); ?> style="margin: 0; transform: scale(1.25); cursor: pointer;">
                        <label for="subito_hubspot_enabled" style="font-weight: 600; color: #021B31; font-size: 15px; cursor: pointer;">Enable Direct HubSpot Sync</label>
                    </div>

                    <!-- COLLAPSIBLE SETTINGS CONTAINER -->
                    <div id="hubspot-settings-wrapper" style="display: <?php echo $hubspot_enabled ? 'block' : 'none'; ?>;">
                        <!-- PORTAL ID & FORM ID ROW -->
                        <div style="display: flex; gap: 20px; margin-bottom: 24px; flex-wrap: wrap;">
                            <!-- PORTAL ID -->
                            <div style="flex: 1; min-width: 250px;">
                                <label style="display: block; font-weight: 600; color: #021B31; font-size: 13.5px; margin-bottom: 8px;">HubSpot Portal ID / Hub ID</label>
                                <input type="text" name="subito_hubspot_portal_id" id="subito_hubspot_portal_id" value="<?php echo esc_attr( $hubspot_portal_id ); ?>" placeholder="e.g. 244902135" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px;" <?php echo $hubspot_enabled ? 'required' : ''; ?>>
                            </div>

                            <!-- FORM ID -->
                            <div style="flex: 1; min-width: 250px;">
                                <label style="display: block; font-weight: 600; color: #021B31; font-size: 13.5px; margin-bottom: 8px;">HubSpot Form ID</label>
                                <input type="text" name="subito_hubspot_form_id" id="subito_hubspot_form_id" value="<?php echo esc_attr( $hubspot_form_id ); ?>" placeholder="e.g. 1a2b3c4d-5e6f-7a8b-9c0d-1e2f3a4b" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-family: monospace; font-size: 13px;" <?php echo $hubspot_enabled ? 'required' : ''; ?>>
                            </div>
                        </div>

                        <!-- IMPORTANT NOTIFICATION REGARDING FIELD INTEGRATION -->
                        <div style="background: #fffbef; border-left: 4px solid #ca8a04; padding: 16px; border-radius: 6px; font-size: 13.5px; color: #854d0e; line-height: 1.6; margin-bottom: 24px; box-sizing: border-box;">
                            <strong>⚠️ CRITICAL HUBSPOT CONFIGURATION REQUIREMENT:</strong>
                            <p style="margin: 6px 0 0 0;">HubSpot's Form Submission processor <strong>only maps fields that are actively placed inside your HubSpot Form's visual layout</strong>. If the field is omitted from your form in your HubSpot Portal's Form Editor, HubSpot will discard its value.</p>
                            <p style="margin: 8px 0 0 0;">To ensure the <strong>Address</strong> and <strong>Discipline</strong> fields can be mapped successfully to your HubSpot Contact details, you must add fields with these internal names in your HubSpot Form Editor:</p>
                            <ul style="margin: 6px 0 0 16px; padding: 0; list-style-type: disc;">
                                <li><code>address</code> (for Student Address tracking)</li>
                                <li><code>discipline</code> and/or <code>disciplines</code> (for Instrument/Discipline choices)</li>
                                <li><code>selected_plan</code> (for Selected training plan)</li>
                            </ul>
                        </div>

                        <div style="background: #eff6ff; border-left: 4px solid #09385B; padding: 16px; border-radius: 6px; font-size: 13.5px; color: #1e3a8a; line-height: 1.6; margin-bottom: 28px;">
                            <strong>Field Mapping Guide:</strong> The registration form maps fields directly to HubSpot default properties:
                            <ul style="margin: 8px 0 0 16px; padding: 0; list-style-type: disc;">
                                <li><strong>Full Name</strong> maps to contact property <code>firstname</code> / <code>lastname</code></li>
                                <li><strong>Email Address</strong> maps to contact property <code>email</code></li>
                                <li><strong>Phone Number</strong> maps to contact property <code>phone</code></li>
                                <li><strong>Address</strong> maps to contact property <code>address</code></li>
                                <li><strong>Selected Plan</strong> maps to contact property <code>selected_plan</code></li>
                                <li><strong>Disciplines</strong> maps to contact property <code>disciplines</code> and <code>discipline</code></li>
                            </ul>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; padding-top: 10px; border-top: 1px solid #e4e9ee;">
                        <button type="submit" class="button button-primary" style="background:#021B31; border-color:#021B31; color:#fff; font-weight:600; padding:8px 24px; font-size:14px; height:auto; border-radius:6px; box-shadow:0 3px 6px rgba(2,27,49,0.15); cursor:pointer;">
                            Save Integration Settings
                        </button>
                    </div>
                </div>

                <div id="hubspot-tracking-promo-box" style="background: #fffbef; border: 1px solid #fde047; border-radius: 12px; padding: 24px; box-shadow: 0 4px 12px rgba(243,166,59,0.03); display: <?php echo $hubspot_enabled ? 'block' : 'none'; ?>;">
                    <h3 style="margin-top: 0; font-size: 15px; font-weight: 600; color: #854d0e; display: flex; align-items: center; gap: 8px;">
                        <span class="dashicons dashicons-info" style="color: #eab308; margin-top: 2px;"></span> HubSpot Forms Tracking
                    </h3>
                    <p style="color: #713f12; font-size: 13px; line-height: 1.6; margin-bottom: 0;">Our registration form matches standard semantic HTML structures. By declaring the HubSpot Portal ID and Form ID above, the system uses the official, direct submissions API endpoint which avoids being blocked by browser extensions or client-side adblockers, ensuring 100% lead synchronization security for your student funnel.</p>
                </div>

                <!-- Live Client-Side Fields Control Script -->
                <script type="text/javascript">
                jQuery(document).ready(function($) {
                    function subitoToggleHubspotFields() {
                        if ($('#subito_hubspot_enabled').is(':checked')) {
                            $('#hubspot-settings-wrapper').show();
                            $('#hubspot-tracking-promo-box').show();
                            $('#subito_hubspot_portal_id').prop('required', true);
                            $('#subito_hubspot_form_id').prop('required', true);
                            $('.hubspot-sync-status-badge-connected').css('display', 'inline-flex');
                            $('.hubspot-sync-status-badge-disconnected').css('display', 'none');
                        } else {
                            $('#hubspot-settings-wrapper').hide();
                            $('#hubspot-tracking-promo-box').hide();
                            $('#subito_hubspot_portal_id').prop('required', false);
                            $('#subito_hubspot_form_id').prop('required', false);
                            $('.hubspot-sync-status-badge-connected').css('display', 'none');
                            $('.hubspot-sync-status-badge-disconnected').css('display', 'inline-flex');
                        }
                    }
                    // Initial load configuration matching the checkbox
                    subitoToggleHubspotFields();
                    
                    // Bind change handler with smooth animation
                    $('#subito_hubspot_enabled').on('change', function() {
                        if ($(this).is(':checked')) {
                            $('#hubspot-settings-wrapper').slideDown(250);
                            $('#hubspot-tracking-promo-box').slideDown(250);
                            $('#subito_hubspot_portal_id').prop('required', true);
                            $('#subito_hubspot_form_id').prop('required', true);
                            $('.hubspot-sync-status-badge-connected').css('display', 'inline-flex');
                            $('.hubspot-sync-status-badge-disconnected').css('display', 'none');
                        } else {
                            $('#hubspot-settings-wrapper').slideUp(250);
                            $('#hubspot-tracking-promo-box').slideUp(250);
                            $('#subito_hubspot_portal_id').prop('required', false);
                            $('#subito_hubspot_form_id').prop('required', false);
                            $('.hubspot-sync-status-badge-connected').css('display', 'none');
                            $('.hubspot-sync-status-badge-disconnected').css('display', 'inline-flex');
                        }
                    });
                });
                </script>
            </form>
        </div>
        <?php
    }

    /**
     * Add custom page templates to the page template selection.
     */
    public function add_page_templates( $templates, $theme, $post ) {
        $templates['subito-student-portal-template.php'] = __( 'Subito Student Portal', 'subito-student-portal' );
        $templates['subito-student-dashboard-template.php'] = __( 'Subito Student Dashboard', 'subito-student-portal' );
        $templates['subito-student-builder-template.php'] = __( 'Subito Custom Page Builder Template', 'subito-student-portal' );
        return $templates;
    }

    /**
     * Set path for custom page templates registered in the plugin.
     */
    public function load_page_templates( $template ) {
        // Dynamic override for all WooCommerce pages (Cart, Checkout, Account, Shop, Product archives)
        if ( class_exists( 'WooCommerce' ) ) {
            if ( is_cart() || is_checkout() || is_account_page() || is_woocommerce() ) {
                $file = SUBITO_PORTAL_PATH . 'templates/woocommerce-template.php';
                if ( file_exists( $file ) ) {
                    return $file;
                }
            }
        }

        global $post;

        if ( ! $post ) {
            return $template;
        }

        $template_name = get_post_meta( $post->ID, '_wp_page_template', true );

        if ( 'subito-student-portal-template.php' === $template_name ) {
            $file = SUBITO_PORTAL_PATH . 'templates/portal-template.php';
            if ( file_exists( $file ) ) {
                return $file;
            }
        }

        if ( 'subito-student-dashboard-template.php' === $template_name ) {
            $file = SUBITO_PORTAL_PATH . 'templates/dashboard-template.php';
            if ( file_exists( $file ) ) {
                return $file;
            }
        }

        if ( 'subito-student-builder-template.php' === $template_name ) {
            $file = SUBITO_PORTAL_PATH . 'templates/builder-template.php';
            if ( file_exists( $file ) ) {
                return $file;
            }
        }

        return $template;
    }

    /**
     * Enqueue custom CSS and fonts for the WordPress login, lost password and registration screens.
     */
    public function enqueue_login_custom_styles() {
        ?>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
        <style type="text/css">
            body.login {
                background-color: #FFFDF0 !important;
                background: #FFFDF0 !important;
                font-family: 'Inter', sans-serif !important;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }
            #login {
                padding: 40px 0 !important;
                width: 100%;
                max-width: 440px !important;
            }
            #login h1 a {
                background-image: url('https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png') !important;
                background-size: contain !important;
                background-position: center !important;
                background-repeat: no-repeat !important;
                width: 100% !important;
                height: 72px !important;
                max-width: 250px !important;
                margin: 0 auto 30px auto !important;
                display: block !important;
            }
            /* Custom Form Styling */
            .login form {
                background: #ffffff !important;
                border: 1px solid #e4e9ee !important;
                border-radius: 20px !important;
                box-shadow: 0 20px 48px -15px rgba(2, 27, 49, 0.15), 0 8px 20px -8px rgba(2, 27, 49, 0.08) !important;
                padding: 38px 30px !important;
                margin-top: 0 !important;
            }
            .login label {
                font-family: 'Poppins', sans-serif !important;
                font-weight: 500 !important;
                font-size: 13px !important;
                color: #021B31 !important;
                margin-bottom: 6px !important;
                display: inline-block !important;
            }
            .login input[type="text"],
            .login input[type="password"],
            .login input[type="email"] {
                font-family: 'Inter', sans-serif !important;
                background: #FDFDF6 !important;
                border: 1.5px solid #e4e9ee !important;
                border-radius: 8px !important;
                padding: 10px 14px !important;
                font-size: 14px !important;
                color: #021B31 !important;
                box-shadow: none !important;
                transition: all 0.2s ease !important;
            }
            .login input[type="text"]:focus,
            .login input[type="password"]:focus,
            .login input[type="email"]:focus {
                border-color: #09385B !important;
                background: #ffffff !important;
                box-shadow: 0 0 0 3px rgba(9, 56, 91, 0.12) !important;
                outline: none !important;
            }
            /* Button Styling */
            .login .wp-submit input[type="submit"],
            .login .button-primary {
                background-color: #09385B !important;
                background: #09385B !important;
                border: 1px solid #09385B !important;
                color: #FAF8EB !important;
                font-family: 'Poppins', sans-serif !important;
                font-weight: 600 !important;
                text-shadow: none !important;
                box-shadow: 0 4px 12px rgba(9, 56, 91, 0.2) !important;
                border-radius: 8px !important;
                padding: 8px 24px !important;
                height: auto !important;
                font-size: 14px !important;
                transition: all 0.2s ease !important;
                float: none !important;
                width: 100% !important;
                margin-top: 10px !important;
                cursor: pointer;
            }
            .login .wp-submit input[type="submit"]:hover,
            .login .button-primary:hover {
                background-color: #0a4571 !important;
                background: #0a4571 !important;
                border-color: #0a4571 !important;
                color: #ffffff !important;
                transform: translateY(-1px) !important;
            }
            /* Forgot / Back Links */
            .login #nav, .login #backtoblog {
                text-align: center !important;
                padding: 10px 0 0 0 !important;
                margin: 12px 0 0 0 !important;
                font-size: 13px !important;
            }
            .login #nav a, .login #backtoblog a {
                color: #09385B !important;
                font-family: 'Inter', sans-serif !important;
                font-weight: 500 !important;
                text-decoration: none !important;
                transition: color 0.15s ease !important;
            }
            .login #nav a:hover, .login #backtoblog a:hover {
                color: #88c057 !important;
            }
            /* Notices / Status Messages */
            .login .message, .login .notice, .login #login_error {
                border-radius: 8px !important;
                border-left-width: 4px !important;
                font-size: 13px !important;
                margin-bottom: 20px !important;
                padding: 12px 16px !important;
                box-shadow: 0 4px 12px rgba(2, 27, 49, 0.04) !important;
                font-family: 'Inter', sans-serif !important;
            }
            .login .message, .login .notice {
                background-color: #f0f7f4 !important;
                border-left-color: #167e43 !important;
                color: #167e43 !important;
            }
            .login #login_error {
                background-color: #feeef0 !important;
                border-left-color: #e0495b !important;
                color: #e0495b !important;
            }
            /* Checkbox Styling */
            .login input[type="checkbox"] {
                border: 1.5px solid #cbd5e0 !important;
                border-radius: 4px !important;
                background: #fff !important;
                margin-top: 2px !important;
            }
            .login input[type="checkbox"]:checked {
                background-color: #09385B !important;
                border-color: #09385B !important;
            }
            .login input[type="checkbox"]:checked::before {
                color: #ffffff !important;
            }
            /* Back to blog styling alignment */
            .login #backtoblog {
                display: none !important;
            }
        </style>
        <?php
    }

    /**
     * Change custom login logo URL redirecting back to homepage.
     */
    public function custom_login_header_url() {
        return home_url();
    }

    /**
     * Change custom login logo title text.
     */
    public function custom_login_header_text() {
        return get_bloginfo( 'name' );
    }

    /**
     * Send email notifications to students when a new class schedule is published.
     */
    public function notify_student_on_new_schedule( $post_id, $post, $update ) {
        // Only trigger on publish status.
        if ( ! $post || $post->post_status !== 'publish' ) {
            return;
        }

        // Prevent duplicate notifications.
        if ( get_post_meta( $post_id, '_schedule_notification_sent', true ) === 'yes' ) {
            return;
        }

        // Fetch custom field metadata.
        $schedule_type = get_post_meta( $post_id, 'schedule_type', true );
        $plan_type_legacy = get_post_meta( $post_id, '_subito_plan_type', true );

        // If both are empty, the editor might not have saved ACF fields yet during initial publish.
        // We will skip sending this turn, and it will be caught on the next save when details are filled.
        if ( empty( $schedule_type ) && empty( $plan_type_legacy ) ) {
            return;
        }

        $class_date_raw = get_post_meta( $post_id, 'class_date', true );
        if ( empty( $class_date_raw ) ) {
            $class_date_raw = get_post_meta( $post_id, '_subito_class_date', true );
        }

        $class_time_raw = get_post_meta( $post_id, 'class_time', true );
        if ( empty( $class_time_raw ) ) {
            $class_time_raw = get_post_meta( $post_id, '_subito_class_time', true );
        }

        $instructor = get_post_meta( $post_id, 'instructor_name', true );
        if ( empty( $instructor ) ) {
            $instructor = get_post_meta( $post_id, '_subito_instructor', true );
        }

        // Determine plan targeting
        $selected_plan_target = '';
        if ( stripos( $schedule_type, 'piano' ) !== false || stripos( $plan_type_legacy, 'piano' ) !== false ) {
            $selected_plan_target = 'Piano Program';
        } elseif ( stripos( $schedule_type, 'private' ) !== false || stripos( $plan_type_legacy, 'private' ) !== false ) {
            $selected_plan_target = 'Private Lesson';
        }

        if ( empty( $selected_plan_target ) ) {
            return;
        }

        // Format Class Date safely
        $formatted_date = '';
        if ( ! empty( $class_date_raw ) ) {
            $clean_date = str_replace( array( '-', '/', '.' ), '', $class_date_raw );
            if ( strlen( $clean_date ) === 8 && is_numeric( $clean_date ) ) {
                $year      = substr( $clean_date, 0, 4 );
                $month     = substr( $clean_date, 4, 2 );
                $day       = substr( $clean_date, 6, 2 );
                $timestamp = mktime( 0, 0, 0, $month, $day, $year );
                $formatted_date = date( 'l, M d, Y', $timestamp );
            } else {
                $time_stamp = strtotime( $class_date_raw );
                $formatted_date = $time_stamp ? date( 'l, M d, Y', $time_stamp ) : $class_date_raw;
            }
        } else {
            $formatted_date = 'Date TBD';
        }

        // Format Class Time safely
        $formatted_time = '';
        if ( ! empty( $class_time_raw ) ) {
            $time_stamp = strtotime( $class_time_raw );
            $formatted_time = $time_stamp ? date( 'g:i A', $time_stamp ) : $class_time_raw;
        } else {
            $formatted_time = 'Time TBD';
        }

        if ( empty( $instructor ) ) {
            $instructor = 'TBD';
        }

        // Query students belonging to target plan.
        $student_query = new WP_User_Query( array(
            'role'       => 'student',
            'meta_key'   => 'selected_plan',
            'meta_value' => $selected_plan_target,
        ) );
        $students = $student_query->get_results();

        if ( empty( $students ) ) {
            return;
        }

        $dashboard_url = site_url( '/student-dashboard/' );
        $headers       = array( 'Content-Type: text/html; charset=UTF-8' );

        // Mark as sent before sending loop to avoid infinite loop or duplicate sends on failure.
        update_post_meta( $post_id, '_schedule_notification_sent', 'yes' );

        foreach ( $students as $student ) {
            $email = $student->user_email;
            $name  = $student->display_name;

            $subject = 'New Class Scheduled: ' . $post->post_title . ' — Subito Education';
            
            $body = "
            <div style='font-family: Arial, sans-serif; background-color: #FFFDF0; padding: 30px; margin: 0; color: #021B31;'>
                <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; border: 1px solid #e4e9ee; overflow: hidden; box-shadow: 0 4px 12px rgba(2, 27, 49, 0.05);'>
                    <!-- Header -->
                    <div style='background-color: #021B31; padding: 24px; text-align: center;'>
                        <img src='https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png' alt='Subito Education' style='height: 48px; width: auto; max-width: 100%;'>
                    </div>
                    <!-- Body -->
                    <div style='padding: 30px; line-height: 1.6;'>
                        <span style='font-size: 11px; font-weight: bold; background-color: #FFFDD0; color: #021B31; padding: 4px 10px; border-radius: 100px; text-transform: uppercase;'>New Schedule Added</span>
                        <h2 style='font-family: Arial, sans-serif; font-weight: bold; color: #021B31; margin-top: 12px; margin-bottom: 18px; font-size: 20px;'>A New Lesson Has Been Scheduled!</h2>
                        <p>Dear {$name},</p>
                        <p>A new class schedule has been registered on your Subito roster for your <strong>{$selected_plan_target}</strong> membership:</p>
                        
                        <div style='background-color: #FAF8EB; border-left: 4px solid #09385B; padding: 18px; margin: 20px 0; border-radius: 0 8px 8px 0;'>
                            <h3 style='margin: 0 0 10px 0; font-size: 16px; color: #021B31; font-weight: bold;'>{$post->post_title}</h3>
                            <p style='margin: 0 0 6px 0; font-size: 14px;'><strong>📅 Date:</strong> {$formatted_date}</p>
                            <p style='margin: 0 0 6px 0; font-size: 14px;'><strong>⏰ Time:</strong> {$formatted_time}</p>
                            <p style='margin: 0 0 6px 0; font-size: 14px;'><strong>👨‍🏫 Faculty:</strong> {$instructor}</p>
                        </div>
                        
                        <p>You can access your live class session directly from your portal dashboard at your scheduled time:</p>
                        <p style='margin: 24px 0; text-align: center;'>
                            <a href='" . esc_url( $dashboard_url ) . "' style='background-color: #09385B; color: #FAF8EB; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; display: inline-block;'>Go to Student Dashboard</a>
                        </p>
                        
                        <p>If you have any scheduling conflicts or questions, please reach out to our team.</p>
                    </div>
                    <!-- Footer -->
                    <div style='background-color: #FAF8EB; padding: 20px; text-align: center; border-top: 1px solid #e4e9ee;'>
                        <p style='font-size: 12px; color: #5b6b78; margin: 0;'>&copy; 2026 Subito Education. All rights reserved.</p>
                        <p style='font-size: 11px; color: #cbd5e0; margin: 4px 0 0 0;'>support@subito.vip</p>
                    </div>
                </div>
            </div>";

            try {
                @wp_mail( $email, $subject, $body, $headers );
            } catch ( Exception $e ) {
                // Silence
            } catch ( Error $e ) {
                // Silence
            }
        }
    }

    /**
     * Redirect WooCommerce checkouts straight back to student-portal Dashboard
     */
    public function redirect_woo_checkout_to_dashboard( $return_url, $order ) {
        $portal_url = site_url( '/student-dashboard/' );
        if ( ! empty( $portal_url ) ) {
            $return_url = add_query_arg( array(
                'order_completed' => 'true',
                'order_num'       => $order->get_order_number(),
            ), $portal_url );
        }
        return $return_url;
    }

    /**
     * Disable unnecessary WooCommerce My Account navigation tabs
     */
    public function custom_woocommerce_account_menu_items( $items ) {
        // Remove payment methods, address edits, downloads and subscriptions
        unset( $items['payment-methods'] );
        unset( $items['edit-address'] );
        unset( $items['downloads'] );
        unset( $items['subscriptions'] );
        
        // Ensure standard names are pristine
        if ( isset( $items['orders'] ) ) {
            $items['orders'] = __( 'My Orders', 'subito-student-portal' );
        }
        if ( isset( $items['edit-account'] ) ) {
            $items['edit-account'] = __( 'Account Details', 'subito-student-portal' );
        }
        
        return $items;
    }

    /**
     * Force WooCommerce Stripe Gateway option settings to run in standard Card Field mode
     * instead of blocks/UPE mode, and enforce Test Mode for frictionless testing.
     */
    public function force_woocommerce_stripe_settings( $settings ) {
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }
        $settings['testmode'] = 'yes';
        $settings['upe_enabled'] = 'no';
        $settings['upe_checkout_experience_enabled'] = 'no';
        return $settings;
    }

    /**
     * Intercept render content of the Checkout and Cart pages to force standard classic shortcodes.
     * This bypasses the Gutenberg blocks rendering bugs, double script loading, or version mismatches.
     */
    public function force_classic_woocommerce_shortcodes_on_content( $content ) {
        if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
            return do_shortcode( '[woocommerce_checkout]' );
        }
        if ( function_exists( 'is_cart' ) && is_cart() ) {
            return do_shortcode( '[woocommerce_cart]' );
        }
        return $content;
    }
}

// Instantiate.
add_action( 'plugins_loaded', array( 'Subito_Student_Portal', 'get_instance' ) );
