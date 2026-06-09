<?php
/**
 * AJAX Action Handlers for Subito Student Portal.
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Subito_Portal_AJAX {

    /**
     * Init actions.
     */
    public static function init() {
        // Register actions.
        add_action( 'wp_ajax_subito_ajax_login', array( __CLASS__, 'handle_login' ) );
        add_action( 'wp_ajax_nopriv_subito_ajax_login', array( __CLASS__, 'handle_login' ) );

        add_action( 'wp_ajax_subito_ajax_register', array( __CLASS__, 'handle_registration' ) );
        add_action( 'wp_ajax_nopriv_subito_ajax_register', array( __CLASS__, 'handle_registration' ) );

        add_action( 'wp_ajax_subito_confirm_simpay', array( __CLASS__, 'confirm_simpay_payment' ) );
        add_action( 'wp_ajax_nopriv_subito_confirm_simpay', array( __CLASS__, 'confirm_simpay_payment' ) );
        
        // Profile update AJAX (for logged-in student)
        add_action( 'wp_ajax_subito_update_profile', array( __CLASS__, 'handle_profile_update' ) );

        // WooCommerce checkout redirect AJAX
        add_action( 'wp_ajax_subito_ajax_checkout_woo_cart', array( __CLASS__, 'handle_woo_checkout' ) );
        add_action( 'wp_ajax_nopriv_subito_ajax_checkout_woo_cart', array( __CLASS__, 'handle_woo_checkout' ) );
    }

    /**
     * AJAX Login Handler.
     */
    public static function handle_login() {
        // Verify nonce for security.
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );

        $email    = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
        $password = isset( $_POST['password'] ) ? $_POST['password'] : '';

        if ( empty( $email ) || empty( $password ) ) {
            wp_send_json_error( array( 'message' => __( 'Please fill in both fields.', 'subito-student-portal' ) ) );
        }

        // Authenticate credentials.
        $credentials = array(
            'user_login'    => $email,
            'user_password' => $password,
            'remember'      => true,
        );

        $user = wp_signon( $credentials, is_ssl() );

        if ( is_wp_error( $user ) ) {
            wp_send_json_error( array( 'message' => __( 'Invalid email or password.', 'subito-student-portal' ) ) );
        }

        // Check if role is student or administrator.
        $allowed_roles = array( 'student', 'administrator' );
        $user_roles    = (array) $user->roles;
        $has_access    = false;

        foreach ( $allowed_roles as $role ) {
            if ( in_array( $role, $user_roles ) ) {
                $has_access = true;
                break;
            }
        }

        if ( ! $has_access ) {
            // Logout immediately.
            wp_logout();
            wp_send_json_error( array( 'message' => __( 'Only students can access this portal.', 'subito-student-portal' ) ) );
        }

        // Successful login, direct to Student dashboard.
        wp_send_json_success( array(
            'message'      => __( 'Login successful! Redirecting...', 'subito-student-portal' ),
            'redirect_url' => site_url( '/student-dashboard/' ),
        ) );
    }

    /**
     * AJAX Registration Handler (Creates WordPress 'student' user).
     */
    public static function handle_registration() {
        // Security check.
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );

        $form_fields = Subito_Student_Portal::get_default_form_fields();
        $form_values = array();
        $fullname = '';
        $email = '';

        foreach ( $form_fields as $field ) {
            $key = $field['key'];
            $val = '';

            if ( isset( $_POST[$key] ) ) {
                if ( $field['type'] === 'textarea' ) {
                    $val = sanitize_textarea_field( $_POST[$key] );
                } elseif ( $field['type'] === 'email' ) {
                    $val = sanitize_email( $_POST[$key] );
                } else {
                    $val = sanitize_text_field( $_POST[$key] );
                }
            }

            // Validation.
            if ( ! empty( $field['required'] ) && empty( $val ) ) {
                wp_send_json_error( array( 'message' => sprintf( __( 'Field "%s" is required.', 'subito-student-portal' ), $field['label'] ) ) );
            }

            if ( $key === 'fullname' ) {
                $fullname = $val;
            } elseif ( $key === 'email' ) {
                $email = $val;
            }

            $form_values[$key] = $val;
        }
        
        // Multi-discipline checkboxes.
        $disciplines = isset( $_POST['disciplines'] ) ? (array) $_POST['disciplines'] : array();
        $disciplines = array_map( 'sanitize_text_field', $disciplines );

        $selected_plan = isset( $_POST['selected_plan'] ) ? sanitize_text_field( $_POST['selected_plan'] ) : '';

        if ( empty( $disciplines ) ) {
            wp_send_json_error( array( 'message' => __( 'Please select at least one instrument in step 2.', 'subito-student-portal' ) ) );
        }

        if ( ! in_array( $selected_plan, array( 'Piano Program', 'Private Lesson' ) ) ) {
            wp_send_json_error( array( 'message' => __( 'Please select a training tier in step 3.', 'subito-student-portal' ) ) );
        }

        // Check if user already exists.
        if ( email_exists( $email ) ) {
            wp_send_json_error( array( 'message' => __( 'An account with this email already exists.', 'subito-student-portal' ) ) );
        }

        // Generate password.
        $password = wp_generate_password( 12, true );

        // Create user.
        $user_id = wp_create_user( $email, $password, $email );

        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
        }

        // Update display name and role.
        wp_update_user( array(
            'ID'           => $user_id,
            'display_name' => $fullname,
            'role'         => 'student',
        ) );

        // Save metadata dynamically.
        foreach ( $form_values as $key => $val ) {
            update_user_meta( $user_id, $key, $val );
        }

        // Also save for backwards compatibility with any existing queries
        if ( isset( $form_values['phone'] ) ) {
            update_user_meta( $user_id, 'phone', $form_values['phone'] );
        }
        if ( isset( $form_values['address'] ) ) {
            update_user_meta( $user_id, 'address', $form_values['address'] );
        }

        update_user_meta( $user_id, 'discipline', $disciplines );
        update_user_meta( $user_id, 'selected_plan', $selected_plan );
        update_user_meta( $user_id, 'payment_status', 'pending' );
        update_user_meta( $user_id, 'registration_date', current_time( 'mysql' ) );

        // HubSpot Integration
        $hubspot_enabled = get_option( 'subito_hubspot_enabled', 0 );
        $portal_id = get_option( 'subito_hubspot_portal_id', '' );
        $form_id = get_option( 'subito_hubspot_form_id', '' );

        if ( $hubspot_enabled && ! empty( $portal_id ) && ! empty( $form_id ) ) {
            $hs_fields = array();
            
            // Map our dynamic fields to HubSpot
            foreach ( $form_fields as $field ) {
                $key = $field['key'];
                $val = isset( $form_values[$key] ) ? $form_values[$key] : '';
                $hs_prop = ! empty( $field['hubspot_property'] ) ? $field['hubspot_property'] : $key;
                
                if ( $hs_prop === 'firstname' ) {
                    // Split Full Name into First Name and Last Name to display cleanly in HubSpot contact views
                    $parts = explode( ' ', trim( $val ), 2 );
                    $first_name = $parts[0];
                    $last_name = isset( $parts[1] ) ? $parts[1] : '';
                    
                    $hs_fields[] = array(
                        'name'         => 'firstname',
                        'value'        => $first_name,
                    );
                    if ( ! empty( $last_name ) ) {
                        $hs_fields[] = array(
                            'name'         => 'lastname',
                            'value'        => $last_name,
                        );
                    }
                } else {
                    $hs_fields[] = array(
                        'name'         => $hs_prop,
                        'value'        => $val,
                    );
                }
            }

            // Also map disciplines & plan
            $hs_fields[] = array(
                'name'         => 'disciplines',
                'value'        => implode( ';', $disciplines ), // HubSpot multiselect properties are semicolon-delimited
            );
            $hs_fields[] = array(
                'name'         => 'discipline',
                'value'        => implode( ';', $disciplines ), // Support singular CRM property
            );
            $hs_fields[] = array(
                'name'         => 'selected_plan',
                'value'        => $selected_plan,
            );

            // Context (UTK cookie & URL)
            $hutk = isset( $_COOKIE['hubspotutk'] ) ? sanitize_text_field( $_COOKIE['hubspotutk'] ) : '';

            $api_url = "https://api.hsforms.com/submissions/v3/integration/submit/{$portal_id}/{$form_id}";
            $body = array(
                'fields'  => $hs_fields,
                'context' => array(
                    'hutk'     => $hutk,
                    'pageUri'  => site_url( $_SERVER['REQUEST_URI'] ),
                    'pageName' => 'Subito Student Registration Portal',
                ),
            );

            // POST to HubSpot and track the results in error log for quick diagnostic/tuning
            $response = wp_remote_post( $api_url, array(
                'headers' => array( 'Content-Type' => 'application/json' ),
                'body'    => json_encode( $body ),
                'timeout' => 15,
            ) );

            if ( is_wp_error( $response ) ) {
                error_log( 'HubSpot Sync Error: ' . $response->get_error_message() );
            } else {
                $status_code = wp_remote_retrieve_response_code( $response );
                $response_body = wp_remote_retrieve_body( $response );
                if ( $status_code !== 200 && $status_code !== 204 ) {
                    error_log( "HubSpot Sync Failure. Status: {$status_code}, Body: " . $response_body );
                } else {
                    error_log( "HubSpot Sync Success. Created/Updated contact successfully for user email: " . $email );
                }
            }
        }

        // Generate key for password setup safely.
        $user_data = get_userdata( $user_id );
        $key = '';
        if ( $user_data ) {
            $key_res = get_password_reset_key( $user_data );
            if ( ! is_wp_error( $key_res ) ) {
                $key = $key_res;
            }
        }
        $set_password_url = network_site_url( "wp-login.php?action=rp&key=" . rawurlencode( $key ) . "&login=" . rawurlencode( $email ), 'login' );

        // Automatically log in user after creation.
        wp_clear_auth_cookie();
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id );

        // Mail Setup.
        $to      = $email;
        $subject = 'Welcome to Subito Education — Confirm Your Account';
        $headers = array( 'Content-Type: text/html; charset=UTF-8' );

        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; color: #021B31; line-height: 1.6;'>
            <h2 style='color: #09385B;'>Welcome to Subito Education!</h2>
            <p>Dear {$fullname},</p>
            <p>Your student account has been created successfully with selected membership: <strong>{$selected_plan}</strong>.</p>
            <p>To finalize setting up your student profile and set your login password, please click the secure link below:</p>
            <p style='margin: 24px 0;'><a href='" . esc_url( $set_password_url ) . "' style='background-color: #09385B; color: #fff; padding: 12px 24px; text-decoration: none; border-radius: 4px; font-weight: bold;'>Set Your Custom Password</a></p>
            <p>If you have any questions or require support, please don't hesitate to reach out to us.</p>
            <hr style='border:none; border-top:1px solid #eee; margin:30px 0;'>
            <p style='font-size: 11px; color: #5b6b78;'>This is an automated enrollment notification from Subito Education Student Portal.</p>
        </div>";

        try {
            @wp_mail( $to, $subject, $body, $headers );
        } catch ( Exception $e ) {
            // Silence exceptions to avoid blocking registration.
        } catch ( Error $e ) {
            // Silence errors to avoid blocking registration.
        }

        // Clean any output buffers that might contain PHP warnings to ensure valid JSON payload has no prepended text.
        if ( ob_get_length() ) {
            ob_clean();
        }

        // Send Success state.
        wp_send_json_success( array(
            'message'       => __( 'Account created successfully! Loading enrollment payment window...', 'subito-student-portal' ),
            'selected_plan' => $selected_plan,
            'user_id'       => $user_id,
        ) );
    }

    /**
     * WP Simple Pay AJAX payment completion callback.
     */
    public static function confirm_simpay_payment() {
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );

        $user_id = is_user_logged_in() ? get_current_user_id() : ( isset( $_POST['user_id'] ) ? intval( $_POST['user_id'] ) : 0 );

        if ( ! $user_id ) {
            wp_send_json_error( array( 'message' => __( 'Missing enrollment authentication. Please log in.', 'subito-student-portal' ) ) );
        }

        // Safe status modification.
        update_user_meta( $user_id, 'payment_status', 'paid' );
        update_user_meta( $user_id, 'payment_date', current_time( 'mysql' ) );

        // Automatically log the user in so they are authenticated on the dashboard.
        wp_clear_auth_cookie();
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id, true );

        wp_send_json_success( array(
            'message'      => __( 'Payment confirmed! Loading your portal dashboard...', 'subito-student-portal' ),
            'redirect_url' => site_url( '/student-dashboard/' ),
        ) );
    }

    /**
     * Profile Update AJAX details.
     */
    public static function handle_profile_update() {
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => __( 'You must be logged in to update your profile.', 'subito-student-portal' ) ) );
        }

        $user_id  = get_current_user_id();
        $fullname = isset( $_POST['fullname'] ) ? sanitize_text_field( $_POST['fullname'] ) : '';
        $phone    = isset( $_POST['phone'] ) ? sanitize_text_field( $_POST['phone'] ) : '';
        $address  = isset( $_POST['address'] ) ? sanitize_textarea_field( $_POST['address'] ) : '';

        $new_password     = isset( $_POST['new_password'] ) ? $_POST['new_password'] : '';
        $confirm_password = isset( $_POST['confirm_password'] ) ? $_POST['confirm_password'] : '';

        if ( empty( $fullname ) ) {
            wp_send_json_error( array( 'message' => __( 'Name cannot be blank.', 'subito-student-portal' ) ) );
        }

        if ( ! empty( $new_password ) ) {
            if ( strlen( $new_password ) < 6 ) {
                wp_send_json_error( array( 'message' => __( 'Password must be at least 6 characters long.', 'subito-student-portal' ) ) );
            }
            if ( $new_password !== $confirm_password ) {
                wp_send_json_error( array( 'message' => __( 'Passwords do not match.', 'subito-student-portal' ) ) );
            }
        }

        // Update user settings
        $user_data = array(
            'ID'           => $user_id,
            'display_name' => $fullname,
        );

        if ( ! empty( $new_password ) ) {
            $user_data['user_pass'] = $new_password;
        }

        wp_update_user( $user_data );

        // If password was updated, refresh their auth cookies.
        if ( ! empty( $new_password ) ) {
            wp_set_auth_cookie( $user_id );
        }

        // Save metadata.
        update_user_meta( $user_id, 'phone', $phone );
        update_user_meta( $user_id, 'address', $address );

        // Handle photo upload if present
        $photo_url = '';
        if ( ! empty( $_FILES['profile_photo']['name'] ) ) {
            if ( ! function_exists( 'wp_handle_upload' ) ) {
                require_once( ABSPATH . 'wp-admin/includes/file.php' );
            }
            
            $uploadedfile = $_FILES['profile_photo'];
            $upload_overrides = array( 'test_form' => false );
            $movefile = wp_handle_upload( $uploadedfile, $upload_overrides );

            if ( $movefile && ! isset( $movefile['error'] ) ) {
                $photo_url = $movefile['url'];
                update_user_meta( $user_id, 'profile_photo', $photo_url );
            } else {
                wp_send_json_error( array( 'message' => sprintf( __( 'Upload Error: %s', 'subito-student-portal' ), $movefile['error'] ) ) );
            }
        }

        wp_send_json_success( array(
            'message' => __( 'Profile updated successfully!', 'subito-student-portal' ),
            'profile_photo_url' => $photo_url,
        ) );
    }

    /**
     * AJAX WooCommerce Cart checkout action.
     */
    public static function handle_woo_checkout() {
        // Force session and cart load if they are null
        if ( class_exists( 'WooCommerce' ) ) {
            if ( is_null( WC()->session ) ) {
                WC()->session = new WC_Session_Handler();
                WC()->session->init();
            }
            if ( is_null( WC()->customer ) ) {
                WC()->customer = new WC_Customer( get_current_user_id(), true );
            }
            if ( is_null( WC()->cart ) ) {
                if ( function_exists( 'wc_load_cart' ) ) {
                    wc_load_cart();
                } else {
                    WC()->cart = new WC_Cart();
                }
            }
        }

        $items = isset( $_POST['items'] ) ? $_POST['items'] : array();

        if ( ! empty( $items ) && is_array( $items ) && class_exists( 'WooCommerce' ) && null !== WC()->cart ) {
            // Empty existing cart first to guarantee only the chosen products remain
            WC()->cart->empty_cart();

            foreach ( $items as $item ) {
                $product_id = intval( $item['id'] );
                $qty        = intval( $item['qty'] );
                if ( $product_id > 0 && $qty > 0 ) {
                    WC()->cart->add_to_cart( $product_id, $qty );
                }
            }
        }

        // Determine checkout redirect URL
        $checkout_url = 'https://m9x.fc6.myftpupload.com/checkout/';
        if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_checkout_url' ) ) {
            $wc_url = wc_get_checkout_url();
            if ( ! empty( $wc_url ) ) {
                $checkout_url = $wc_url;
            }
        }

        wp_send_json_success( array(
            'redirect' => $checkout_url,
        ) );
    }
}

// Instantiate.
Subito_Portal_AJAX::init();
