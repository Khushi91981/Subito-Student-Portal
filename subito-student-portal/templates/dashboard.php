<?php
/**
 * Template for Subito Student Dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Security validations.
if ( ! is_user_logged_in() ) {
    ?>
    <div class="subito-portal-container" style="min-height: auto !important; padding: 40px 16px !important; background: #021B31 !important;">
        <div class="subito-auth-card" style="display: flex !important; flex-direction: column !important; align-items: center !important; text-align: center !important; justify-content: center !important; padding: 48px !important; max-width: 500px !important; margin: 40px auto !important;">
            <div style="font-size: 48px; margin-bottom: 16px;">🔐</div>
            <h2 style="font-family: 'Poppins', sans-serif !important; font-weight: 600 !important; font-size: 24px !important; color: #021B31 !important; margin: 0 0 12px 0 !important; text-align: center !important; width: 100% !important; display: block !important;">Access Restricted</h2>
            <p style="color: #5b6b78 !important; text-align: center !important; margin: 0 0 24px 0 !important; font-size:14px; line-height:1.5; max-width: 100% !important; font-family: 'Inter', sans-serif !important;">Please log in to your Subito student account to access your live learning portal.</p>
            <a href="<?php echo esc_url( site_url( '/student-portal/' ) ); ?>" class="subito-btn-primary" style="display:inline-flex !important; align-items: center !important; justify-content: center !important; text-decoration:none !important; width: 100% !important; max-width:240px !important; margin: 0 auto !important; color:#ffffff !important; padding: 14px 28px !important; font-weight:600 !important; border-radius: 12px !important;">Go to Login</a>
        </div>
    </div>
    <?php
    return;
}

$user = wp_get_current_user();
$roles = (array) $user->roles;

// Allow student and admin roles
if ( ! in_array( 'student', $roles ) && ! in_array( 'administrator', $roles ) ) {
    ?>
    <div class="subito-portal-container" style="min-height: auto !important; padding: 40px 16px !important; background: #021B31 !important;">
        <div class="subito-auth-card" style="display: flex !important; flex-direction: column !important; align-items: center !important; text-align: center !important; justify-content: center !important; padding: 48px !important; max-width: 500px !important; margin: 40px auto !important;">
            <div style="font-size: 48px; margin-bottom: 16px;">🛑</div>
            <h2 style="font-family: 'Poppins', sans-serif !important; font-weight: 600 !important; font-size: 24px !important; color: #e0495b !important; margin: 0 0 12px 0 !important; text-align: center !important; width: 100% !important; display: block !important;">Access Denied</h2>
            <p style="color: #5b6b78 !important; text-align: center !important; margin: 0 0 24px 0 !important; font-size:14px; line-height:1.5; max-width: 100% !important; font-family: 'Inter', sans-serif !important;">Only registered student accounts may view the training portal dashboards.</p>
            <a href="<?php echo esc_url( wp_logout_url( site_url( '/student-portal/' ) ) ); ?>" class="subito-btn-primary" style="display:inline-flex !important; align-items: center !important; justify-content: center !important; text-decoration:none !important; background-color:#e0495b !important; background:#e0495b !important; width: 100% !important; max-width:240px !important; margin: 0 auto !important; color:#ffffff !important; padding: 14px 28px !important; font-weight:600 !important; border-radius: 12px !important;">Log Out Account</a>
        </div>
    </div>
    <?php
    return;
}

$user_id = $user->ID;
$display_name = $user->display_name;
$user_email = $user->user_email;

// Fetch custom registration metadata.
$selected_plan = get_user_meta( $user_id, 'selected_plan', true );
$payment_status = get_user_meta( $user_id, 'payment_status', true );
$registration_date = get_user_meta( $user_id, 'registration_date', true );
$phone = get_user_meta( $user_id, 'phone', true );
$address = get_user_meta( $user_id, 'address', true );
$discipline = get_user_meta( $user_id, 'discipline', true );

$formatted_disciplines = is_array( $discipline ) ? implode( ', ', $discipline ) : $discipline;

$profile_photo_url = get_user_meta( $user_id, 'profile_photo', true );
if ( empty( $profile_photo_url ) ) {
    $profile_photo_url = 'https://secure.gravatar.com/avatar/' . md5( strtolower( trim( $user_email ) ) ) . '?s=120&d=mp';
}

// Fallbacks for seeding sandbox
if ( empty( $selected_plan ) ) {
    $selected_plan = 'Piano Program';
}
if ( empty( $payment_status ) ) {
    $payment_status = 'pending';
}
if ( empty( $registration_date ) ) {
    $registration_date = date( 'Y-m-d H:i:s' );
}

// Payment enforcement check.
if ( $payment_status !== 'paid' ) {
    ?>
    <div class="subito-portal-container" style="min-height: auto !important; padding: 40px 16px !important; background: #021B31 !important;">
        <div class="subito-auth-card" style="display: flex !important; flex-direction: column !important; align-items: center !important; text-align: center !important; justify-content: center !important; padding: 48px !important; max-width: 580px !important; margin: 40px auto !important;">
            <div class="subito-success-icon subito-animate-pop" style="background-color: #f3a63b !important; background: #f3a63b !important; box-shadow: 0 12px 28px -10px rgba(243,166,59,0.5) !important; margin: 0 auto 24px !important; display: flex !important; align-items: center !important; justify-content: center !important;">
                <svg viewBox="0 0 24 24" style="stroke:#ffffff !important; stroke-width:3 !important; fill:none !important; width:34px !important; height:34px !important; display:block;"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <h2 style="font-family: 'Poppins', sans-serif !important; font-weight: 600 !important; font-size: 24px !important; color: #021B31 !important; margin: 0 0 12px 0 !important; text-align: center !important; width: 100% !important; display: block !important;">Payment Action Required</h2>
            <p style="color: #5b6b78 !important; text-align: center !important; margin: 0 0 24px 0 !important; font-size:14px; line-height:1.6; max-width: 100% !important; font-family: 'Inter', sans-serif !important;">Your subscription for <strong><?php echo esc_html( $selected_plan ); ?></strong> is currently pending checkout. Complete your membership payment inside the Portal step to unlock your schedule.</p>
            <a href="<?php echo esc_url( site_url( '/student-portal/?payment_retry=true' ) ); ?>" class="subito-btn-primary" style="display:inline-flex !important; align-items: center !important; justify-content: center !important; text-decoration:none !important; width: 100% !important; max-width:320px !important; margin: 0 auto !important; color:#ffffff !important; padding: 14px 28px !important; font-weight:600 !important; border-radius: 12px !important;">Complete Pending Payment Now</a>
        </div>
    </div>
    <?php
    return;
}

// Normalise student's selected plan to ACF schedule_type choices:
// "Piano Program" -> "piano"
// "Private Lesson" -> "private"
$acf_schedule_type = '';
if ( stripos( $selected_plan, 'Piano' ) !== false ) {
    $acf_schedule_type = 'piano';
} elseif ( stripos( $selected_plan, 'Private' ) !== false ) {
    $acf_schedule_type = 'private';
}

// Query class schedules matching either legacy _subito keys or modern ACF keys.
$schedule_query_args = array(
    'post_type'      => 'class-schedule',
    'posts_per_page' => 10,
    'post_status'    => 'publish',
    'meta_query'     => array(
        'relation' => 'OR',
        array(
            'key'     => '_subito_plan_type',
            'value'   => $selected_plan,
            'compare' => '=',
        ),
        array(
            'key'     => 'schedule_type',
            'value'   => $selected_plan,
            'compare' => '=',
        ),
        array(
            'key'     => 'schedule_type',
            'value'   => $acf_schedule_type,
            'compare' => '=',
        ),
    ),
);

$schedules = get_posts( $schedule_query_args );
$nonce = wp_create_nonce( 'subito_portal_nonce_action' );
?>

<div class="subito-portal-container" style="display:block; background:#021B31 !important; padding:40px 16px !important; min-height: 100vh !important;">
    
    <div class="subito-app-core-wrapper">
        
        <!-- SIDEBAR -->
        <div class="subito-dashboard-sidebar">
            <div>
                <!-- Brand logo -->
                <div class="subito-sidebar-logo-box">
                    <img src="https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png" alt="Subito Education">
                </div>
                
                <!-- Navigation -->
                <div class="subito-sidebar-nav">
                    <ul class="subito-sidebar-nav-list">
                        <li>
                            <button type="button" class="subito-sidebar-nav-item subito-sidebar-nav-tab subito-active" data-tab-id="dashboard" onclick="subitoNavigateToTab('dashboard')">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                                <span>Dashboard</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="subito-sidebar-nav-item subito-sidebar-nav-tab" data-tab-id="store" onclick="subitoNavigateToTab('store')">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                                <span>Supplies Store</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="subito-sidebar-nav-item subito-sidebar-nav-tab" data-tab-id="orders" onclick="subitoNavigateToTab('orders')">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>
                                <span>My Orders & Downloads</span>
                            </button>
                        </li>
                        <li>
                            <button type="button" class="subito-sidebar-nav-item subito-sidebar-nav-tab" data-tab-id="profile" onclick="subitoNavigateToTab('profile')">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                <span>Profile Settings</span>
                            </button>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( wp_logout_url( site_url( '/student-portal/' ) ) ); ?>" class="subito-sidebar-nav-item">
                                <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                <span style="color: #e0495b !important;">Log Out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Support Callout Card -->
            <div class="subito-sidebar-help-card">
                <div class="subito-sidebar-help-card-title">Live Guidance?</div>
                <div class="subito-sidebar-help-card-text">Connect directly with our support desk anytime for learning guides.</div>
                <a href="mailto:support@subito.vip" class="subito-sidebar-help-card-btn">Contact Support</a>
            </div>
        </div>
        
        <!-- MAIN CONTENT PANEL -->
        <div class="subito-dashboard-main-content">
            
            <!-- HEADER ROW -->
            <div class="subito-main-header-row">
                <div>
                    <h2 class="subito-header-title" id="subito-dynamic-header-title">Dashboard</h2>
                    <div class="subito-header-date"><?php echo sanitize_text_field( date( 'l, d F Y' ) ); ?></div>
                </div>
                <div class="subito-header-right">
                    <!-- User badge initials style -->
                    <?php 
                    $first_char = mb_substr($display_name, 0, 1);
                    $second_char = '';
                    $name_parts = explode(' ', $display_name);
                    if (count($name_parts) > 1) {
                        $second_char = mb_substr($name_parts[1], 0, 1);
                    }
                    $initials = strtoupper($first_char . $second_char);
                    ?>
                    <div class="subito-header-user-badge">
                        <div class="subito-header-user-badge-initials"><?php echo esc_html($initials); ?></div>
                        <span class="subito-header-user-badge-name"><?php echo esc_html($display_name); ?></span>
                    </div>
                </div>
            </div>
            
            <!-- TAB CONTENT: DASHBOARD -->
            <div class="subito-tab-view-element" id="tab-dashboard">
                <?php if ( isset( $_GET['order_completed'] ) && $_GET['order_completed'] === 'true' ) : 
                    $order_num = isset( $_GET['order_num'] ) ? sanitize_text_field( $_GET['order_num'] ) : '';
                ?>
                    <div style="background-color: #eafdf4; border: 1.5px solid #29a36a; border-radius: 12px; padding: 16px 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px;" id="woo_order_success_banner">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <span style="font-size: 24px;">🎉</span>
                            <div>
                                <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 14px; color: #167e43; margin: 0 0 2px 0;">Order Placed Successfully!</h4>
                                <p style="color: #5b6b78; font-size: 12px; margin: 0; line-height: 1.4;">Thank you for your purchase. We have received your order <?php echo ! empty( $order_num ) ? '<strong>#' . esc_html( $order_num ) . '</strong>' : ''; ?> which is now being processed.</p>
                            </div>
                        </div>
                        <button type="button" style="background: none; border: none; color: #167e43; font-weight: 700; font-size: 18px; cursor: pointer; padding: 4px;" onclick="document.getElementById('woo_order_success_banner').style.display='none';">×</button>
                    </div>
                <?php endif; ?>

                <!-- Welcome Banner -->
                <div class="subito-welcome-banner" style="margin-bottom: 24px;">
                    <div class="subito-welcome-banner-left">
                        <h1 class="subito-welcome-message-title">Hi, <?php echo esc_html( $display_name ); ?></h1>
                        <p class="subito-welcome-message-subtitle">Ready to continue your music journey with our standard and luxury training modules? Track your real-time academic classes, active memberships, and resources package below!</p>
                    </div>
                    <div class="subito-welcome-banner-right">
                        <span style="font-size: 64px;">🎵</span>
                    </div>
                </div>
                
                <!-- Bento Stats Rows -->
                <div class="subito-bento-stats-grid" style="margin-bottom: 24px;">
                    <!-- Bento card 1: Selected Plan -->
                    <div class="subito-bento-card">
                        <div class="subito-bento-header">
                            <span class="subito-bento-card-lbl">Selected Plan</span>
                            <div class="subito-bento-circle-icon" style="background-color: #FAF8EB; color: #021B31;">🎹</div>
                        </div>
                        <div class="subito-bento-card-val"><?php echo esc_html( $selected_plan ); ?></div>
                    </div>
                    
                    <!-- Bento card 2: Payment Status -->
                    <div class="subito-bento-card">
                        <div class="subito-bento-header">
                            <span class="subito-bento-card-lbl">Payment Status</span>
                            <div class="subito-bento-circle-icon" style="background-color: #EAFDF4; color: #167e43;">✓</div>
                        </div>
                        <div class="subito-bento-card-val" style="color: #167e43;">Active / Paid</div>
                    </div>
                    
                    <!-- Bento card 3: Registration Date -->
                    <div class="subito-bento-card">
                        <div class="subito-bento-header">
                            <span class="subito-bento-card-lbl">Registration</span>
                            <div class="subito-bento-circle-icon" style="background-color: #E8F0FE; color: #185a9d;">📅</div>
                        </div>
                        <div class="subito-bento-card-val" style="font-size: 15px;"><?php echo sanitize_text_field( date( 'M d, Y', strtotime( $registration_date ) ) ); ?></div>
                    </div>
                    
                    <!-- Bento card 4: Active Discipline -->
                    <div class="subito-bento-card">
                        <div class="subito-bento-header">
                            <span class="subito-bento-card-lbl">Discipline</span>
                            <div class="subito-bento-circle-icon" style="background-color: #FAF8EB; color: #021B31;">🎻</div>
                        </div>
                        <div class="subito-bento-card-val" style="font-size: 14px;"><?php echo esc_html( empty( $formatted_disciplines ) ? 'Music Instrument' : $formatted_disciplines ); ?></div>
                    </div>
                </div>
                
                <!-- Class Schedules Roster -->
                <div class="subito-content-card-box" id="schedules-anchor">
                    <div class="subito-content-card-title-row">
                        <h3 class="subito-content-card-title">My Learning Class Schedules</h3>
                        <span style="font-size:11.5px; font-weight:700; color:#021B31; background:#FFFDD0; border: 1.5px solid #021B31; padding:4px 12px; border-radius:100px;"><?php echo esc_html( $selected_plan ); ?> Only</span>
                    </div>
                    
                    <div class="schedule-items-wrapper">
                        <?php if ( ! empty( $schedules ) ) : ?>
                            <?php foreach ( $schedules as $sched ) : 
                                // Fetch keys from ACF fields or fallback to seed metadata
                                $class_date_raw = get_post_meta( $sched->ID, 'class_date', true );
                                if ( empty( $class_date_raw ) ) {
                                    $class_date_raw = get_post_meta( $sched->ID, '_subito_class_date', true );
                                }
    
                                $class_time_raw = get_post_meta( $sched->ID, 'class_time', true );
                                if ( empty( $class_time_raw ) ) {
                                    $class_time_raw = get_post_meta( $sched->ID, '_subito_class_time', true );
                                }
    
                                $instructor = get_post_meta( $sched->ID, 'instructor_name', true );
                                if ( empty( $instructor ) ) {
                                    $instructor = get_post_meta( $sched->ID, '_subito_instructor', true );
                                }
    
                                $join_url = get_post_meta( $sched->ID, 'zoom_link', true );
                                if ( empty( $join_url ) ) {
                                    $join_url = get_post_meta( $sched->ID, '_subito_join_url', true );
                                }
    
                                // Format Class Date safely
                                $formatted_date = '';
                                $class_timestamp = 0;
                                if ( ! empty( $class_date_raw ) ) {
                                    // Strip hyphens/slashes to check for Ymd string
                                    $clean_date = str_replace( array( '-', '/', '.' ), '', $class_date_raw );
                                    if ( strlen( $clean_date ) === 8 && is_numeric( $clean_date ) ) {
                                        $year      = substr( $clean_date, 0, 4 );
                                        $month     = substr( $clean_date, 4, 2 );
                                        $day       = substr( $clean_date, 6, 2 );
                                        $timestamp = mktime( 0, 0, 0, $month, $day, $year );
                                        $formatted_date = date( 'l, M d, Y', $timestamp );
                                        $class_timestamp = $timestamp;
                                    } else {
                                        $time_stamp = strtotime( $class_date_raw );
                                        $formatted_date = $time_stamp ? date( 'l, M d, Y', $time_stamp ) : $class_date_raw;
                                        if ( $time_stamp ) {
                                            $class_timestamp = $time_stamp;
                                        }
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
    
                                // Determine if past / expired
                                $is_expired = false;
                                if ( $class_timestamp > 0 ) {
                                    $full_datetime_string = $class_date_raw;
                                    if ( ! empty( $class_time_raw ) ) {
                                        $full_datetime_string .= ' ' . $class_time_raw;
                                    }
                                    $full_timestamp = strtotime( $full_datetime_string );
                                    if ( $full_timestamp ) {
                                        // Session expires 1 hour (3600 seconds) after the class start time
                                        if ( time() > ( $full_timestamp + 3600 ) ) {
                                            $is_expired = true;
                                        }
                                    } else {
                                        // Day fallback (expire if strictly before today)
                                        if ( $class_timestamp < strtotime( 'today' ) ) {
                                            $is_expired = true;
                                        }
                                    }
                                }
    
                                // Determine emoji thumbnail based on class disciplines / title
                                $current_thumb = '🎹';
                                if ( stripos($sched->post_title, 'private') !== false || stripos($formatted_disciplines, 'private') !== false ) {
                                    $current_thumb = '🎻';
                                } elseif ( stripos($sched->post_title, 'voice') !== false || stripos($formatted_disciplines, 'voice') !== false ) {
                                    $current_thumb = '🎤';
                                }
                            ?>
                                <div class="subito-schedule-list-item" style="<?php echo $is_expired ? 'opacity: 0.65;' : ''; ?>">
                                    <div class="subito-schedule-list-left">
                                        <div class="subito-schedule-list-thumb">
                                            <span><?php echo esc_html($current_thumb); ?></span>
                                        </div>
                                        <div class="subito-schedule-list-details">
                                            <div class="subito-schedule-list-item-title">
                                                <span><?php echo esc_html( $sched->post_title ); ?></span>
                                                <?php if ( $is_expired ) : ?>
                                                    <span style="font-size: 9px; font-weight: 700; background-color: #f1f3f5; color: #7a8c99; padding: 2px 6px; border-radius: 100px; text-transform: uppercase;">Expired</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="subito-schedule-list-meta">
                                                📅 <?php echo esc_html( $formatted_date ); ?> at <strong><?php echo esc_html( $formatted_time ); ?></strong>
                                            </div>
                                            <div class="subito-schedule-list-meta-instructor">
                                                Instructor: <strong><?php echo esc_html( $instructor ); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="subito-schedule-list-right">
                                        <?php if ( $is_expired ) : ?>
                                            <span class="subito-btn-primary" style="padding: 8px 18px; font-size: 11px; box-shadow: none; display: inline-flex; white-space: nowrap; width:auto !important; background: #eef1f4 !important; border-color: #eef1f4 !important; color:#a4b2be !important; cursor:not-allowed; border-radius: 8px;">
                                                Class Closed
                                            </span>
                                        <?php else : ?>
                                            <a href="<?php echo esc_url( $join_url ); ?>" target="_blank" class="subito-btn-primary" style="padding: 8px 18px; font-size: 11px; box-shadow: none; display: inline-flex; white-space: nowrap; width:auto !important; color:#ffffff !important; border-radius: 8px;">
                                                Join Classroom
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div style="padding: 40px; text-align: center; border: 1.5px dashed #eef1f4; border-radius: 12px; color: #5b6b78; background:rgba(255,255,255,0.4)">
                                <p style="font-size: 14px; font-weight: 500;">No upcoming classes found on your roster.</p>
                                <p style="font-size: 12px; color: #a4b2be; margin-top: 4px;">Schedules will automatically synchronize with your calendar once faculty registers sessions.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
            
            <!-- TAB CONTENT: MY ORDERS -->
            <div class="subito-tab-view-element" id="tab-orders" style="display: none;">
                
                <!-- DIGITAL DOWNLOADS REGION -->
                <div class="subito-content-card-box" style="margin-bottom: 28px;">
                    <div class="subito-content-card-title-row" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f3f6; padding-bottom: 16px; margin-bottom: 20px;">
                        <div>
                            <h3 class="subito-content-card-title" style="font-family:'Poppins', sans-serif; font-weight:700; font-size:16px; color:#021B31; margin:0;">📥 My Digital Downloads</h3>
                            <p style="color:#5b6b78; font-size:12px; margin:4px 0 0 0;">Access and download your purchased lesson guides, sheet music manuals, and digital assets.</p>
                        </div>
                        <span style="font-size:11.5px; font-weight:700; color:#021B31; background:#eafdf4; border: 1.5px solid #29a36a; padding:6px 14px; border-radius:100px;">Secure Assets</span>
                    </div>

                    <div class="subito-downloads-wrapper">
                        <?php
                        $user_downloads = array();
                        if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_customer_available_downloads' ) ) {
                            $user_downloads = wc_get_customer_available_downloads( $user_id );
                        }

                        if ( ! empty( $user_downloads ) ) :
                            foreach ( $user_downloads as $download ) :
                                $file_ext = strtolower( pathinfo( parse_url( $download['file']['file'], PHP_URL_PATH ), PATHINFO_EXTENSION ) );
                                $file_label = ! empty( $file_ext ) ? strtoupper( $file_ext ) : 'FILE';
                        ?>
                            <div class="subito-schedule-list-item" style="border-left: 4px solid #167e43; display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; background: rgba(255, 255, 255, 0.4); border-radius: 12px; margin-bottom: 14px; border: 1px solid #eef1f4;">
                                <div class="subito-schedule-list-left" style="display: flex; align-items: center; gap: 16px;">
                                    <div class="subito-schedule-list-thumb" style="width: 44px; height: 44px; border-radius: 10px; background: #eafdf4; color: #167e43; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700;">
                                        <span>📄</span>
                                    </div>
                                    <div class="subito-schedule-list-details">
                                        <div class="subito-schedule-list-item-title" style="font-family:'Poppins', sans-serif; font-weight:600; font-size:14.5px; color:#021B31;">
                                            <?php echo esc_html( $download['download_name'] ); ?>
                                        </div>
                                        <div class="subito-schedule-list-meta" style="margin-top: 4px; font-size: 11.5px; color: #5b6b78;">
                                            Product: <strong style="color: #021B31;"><?php echo esc_html( $download['product_name'] ); ?></strong>
                                            <?php if ( ! empty( $download['downloads_remaining'] ) || $download['downloads_remaining'] === 0 ) : ?>
                                                | Remaining: <strong style="color: #021B31;"><?php echo is_numeric( $download['downloads_remaining'] ) ? esc_html( $download['downloads_remaining'] ) : esc_html__( 'Unlimited', 'woocommerce' ); ?></strong>
                                            <?php endif; ?>
                                            <?php if ( ! empty( $download['access_expires'] ) ) : ?>
                                                | Expires: <strong style="color: #021B31;"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $download['access_expires'] ) ) ); ?></strong>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="subito-schedule-list-right">
                                    <a href="<?php echo esc_url( $download['download_url'] ); ?>" class="subito-btn-primary" style="padding: 10px 18px; font-size: 11px; box-shadow: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; width:auto !important; color:#ffffff !important; border-radius: 8px; text-decoration: none;">
                                        <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                        <span>Download (<?php echo esc_html( $file_label ); ?>)</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php else : ?>
                            <div style="padding: 30px; text-align: center; border: 1.5px dashed #eef1f4; border-radius: 12px; color: #5b6b78; background:rgba(255,255,255,0.4);">
                                <span style="font-size: 32px; display: block; margin-bottom: 8px;">📑</span>
                                <p style="font-size: 13.5px; font-weight: 600; margin: 0; font-family:'Poppins', sans-serif; color: #021B31;">No Downloadable Materials Yet</p>
                                <p style="font-size: 11.5px; color: #7a8c99; margin: 4px 0 0 0; max-width: 480px; margin-left: auto; margin-right: auto; line-height: 1.5;">When you buy sheet music books, training PDFs, or downloadable piano exercises, your secure files will dynamically list here for fast access.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ORDERS REGION -->
                <div class="subito-content-card-box" id="orders-anchor">
                    <div class="subito-content-card-title-row" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f3f6; padding-bottom: 16px; margin-bottom: 20px;">
                        <div>
                            <h3 class="subito-content-card-title" style="font-family:'Poppins', sans-serif; font-weight:700; font-size:16px; color:#021B31; margin:0;">📦 My Store Orders</h3>
                            <p style="color:#5b6b78; font-size:12px; margin:4px 0 0 0;">View status and details of your purchased study booklets, tokens, and active equipment accessories.</p>
                        </div>
                        <span style="font-size:11.5px; font-weight:700; color:#021B31; background:#FFFDD0; border: 1.5px solid #021B31; padding:6px 14px; border-radius:100px;">Real-Time Sync</span>
                    </div>
                    
                    <div class="schedule-items-wrapper">
                        <?php 
                        $user_orders = array();
                        if ( class_exists( 'WooCommerce' ) ) {
                            // Dual query lookup - first by customer ID, then fallback to email to ensure guest checkout works
                            $orders_query = wc_get_orders( array(
                                'customer' => $user_id,
                                'status'   => array( 'any' ),
                                'limit'    => 15,
                            ) );
                            
                            if ( empty( $orders_query ) && ! empty( $user_email ) ) {
                                $orders_query = wc_get_orders( array(
                                    'billing_email' => $user_email,
                                    'status'        => array( 'any' ),
                                    'limit'         => 15,
                                ) );
                            }
                            
                            if ( ! empty( $orders_query ) ) {
                                foreach ( $orders_query as $o ) {
                                    $item_names = array();
                                    foreach ( $o->get_items() as $item ) {
                                        $item_names[] = $item->get_name() . ' (x' . $item->get_quantity() . ')';
                                    }
                                    $items_string = implode( ', ', $item_names );

                                    $user_orders[] = array(
                                        'id'         => $o->get_id(),
                                        'number'     => $o->get_order_number(),
                                        'status'     => $o->get_status(),
                                        'total'      => $o->get_total(),
                                        'formatted'  => $o->get_formatted_order_total(),
                                        'date'       => $o->get_date_created() ? $o->get_date_created()->date_i18n( 'M d, Y g:i a' ) : '',
                                        'item_count' => $o->get_item_count(),
                                        'items_list' => $items_string,
                                        'edit_url'   => $o->get_view_order_url(),
                                    );
                                }
                            }
                        }
                        
                        if ( ! empty( $user_orders ) ) : 
                            foreach ( $user_orders as $order ) :
                                $status_color = '#7a8c99';
                                $status_bg = '#f1f3f5';
                                $status_lbl = ucfirst( $order['status'] );
                                if ( $order['status'] === 'completed' ) {
                                    $status_color = '#167e43';
                                    $status_bg = '#eafdf4';
                                } elseif ( $order['status'] === 'processing' ) {
                                    $status_color = '#185a9d';
                                    $status_bg = '#e8f0fe';
                                } elseif ( $order['status'] === 'pending' || $order['status'] === 'on-hold' ) {
                                    $status_color = '#ca6f1e';
                                    $status_bg = '#fff9e6';
                                } elseif ( $order['status'] === 'failed' || $order['status'] === 'cancelled' ) {
                                    $status_color = '#e0495b';
                                    $status_bg = '#fdf2f4';
                                }
                        ?>
                            <div class="subito-schedule-list-item" style="border-left: 4px solid <?php echo esc_attr( $status_color ); ?>; display: flex; justify-content: space-between; align-items: center; padding: 20px; background: rgba(255, 255, 255, 0.4); border-radius: 12px; margin-bottom: 14px; border: 1px solid #eef1f4;">
                                <div class="subito-schedule-list-left" style="display: flex; align-items: center; gap: 16px;">
                                    <div class="subito-schedule-list-thumb" style="width: 48px; height: 48px; border-radius: 10px; background: <?php echo esc_attr( $status_bg ); ?>; color: <?php echo esc_attr( $status_color ); ?>; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                        <span>📦</span>
                                    </div>
                                    <div class="subito-schedule-list-details">
                                        <div class="subito-schedule-list-item-title" style="font-family:'Poppins', sans-serif; font-weight:600; font-size:14.5px; color:#021B31; display: flex; align-items: center; gap: 8px;">
                                            <span>Order #<?php echo esc_html( $order['number'] ); ?></span>
                                            <span style="font-size: 9.5px; font-weight: 700; background-color: <?php echo esc_attr( $status_bg ); ?>; color: <?php echo esc_attr( $status_color ); ?>; padding: 3px 10px; border-radius: 100px; text-transform: uppercase; letter-spacing: 0.3px;">
                                                <?php echo esc_html( $status_lbl ); ?>
                                            </span>
                                        </div>
                                        <div class="subito-schedule-list-meta" style="margin-top: 6px; font-size: 12px; color: #5b6b78; line-height: 1.4;">
                                            Purchased Items: <strong style="color: #021B31;"><?php echo esc_html( $order['items_list'] ); ?></strong>
                                        </div>
                                        <div class="subito-schedule-list-meta-instructor" style="font-size: 11.5px; color: #7a8c99; margin-top: 4px;">
                                            Placed on <?php echo esc_html( $order['date'] ); ?> | Total Paid: <strong style="color: #021B31;"><?php echo wp_kses_post( $order['formatted'] ); ?></strong> (<?php echo esc_html( $order['item_count'] ); ?> item<?php echo $order['item_count'] > 1 ? 's' : ''; ?>)
                                        </div>
                                    </div>
                                </div>
                                <div class="subito-schedule-list-right">
                                    <a href="<?php echo esc_url( $order['edit_url'] ); ?>" target="_blank" class="subito-btn-primary" style="padding: 10px 20px; font-size: 11.5px; box-shadow: none; display: inline-flex; white-space: nowrap; width:auto !important; color:#ffffff !important; border-radius: 8px; text-decoration: none;">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php else : ?>
                            <div style="padding: 40px; text-align: center; border: 1.5px dashed #eef1f4; border-radius: 12px; color: #5b6b78; background:rgba(255,255,255,0.4)">
                                <span style="font-size: 40px; display: block; margin-bottom: 12px;">🛍️</span>
                                <p style="font-size: 14px; font-weight: 600; margin: 0; font-family:'Poppins', sans-serif; color: #021B31;">No Store Orders Found</p>
                                <p style="font-size: 12px; color: #7a8c99; margin: 6px 0 0 0; max-width: 400px; margin-left: auto; margin-right: auto; line-height: 1.5;">When you purchase study gear, training blocks, or sheet manuals from the Supplies Store, your transactions will automatically sync and list here in real-time.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- TAB CONTENT: SUPPLIES STORE -->
            <div class="subito-tab-view-element" id="tab-store" style="display: none;">
                <div style="display: grid; grid-template-columns: 1fr; gap: 24px;">
                    <!-- Intro banner -->
                    <div style="background-color: #ffffff; border: 1.5px solid #eef1f4; border-radius: 18px; padding: 24px;">
                        <h3 style="font-family:'Poppins', sans-serif; font-weight:700; font-size:16px; margin-bottom:4px; color: #021B31;">🛒 Subito Supplies & Store</h3>
                        <p style="color:#5b6b78; font-size:13px; margin: 0;">Order books, virtual coaching credits, and instrument accessories directly to your profile balance.</p>
                    </div>
                    
                    <div class="subito-dual-store-row">
                        <!-- Left Item Catalog -->
                        <div class="subito-catalog-card-grid">
                            <?php
                            $wc_products = array();
                            if ( class_exists( 'WooCommerce' ) ) {
                                $args = array(
                                    'post_type'      => 'product',
                                    'posts_per_page' => 12,
                                    'status'         => 'publish'
                                );
                                $products = get_posts( $args );
                                foreach ( $products as $p ) {
                                    $_product = wc_get_product( $p->ID );
                                    if ( $_product && $_product->is_purchasable() ) {
                                        $wc_products[] = array(
                                            'id'            => $p->ID,
                                            'name'          => $p->post_title,
                                            'price'         => floatval( $_product->get_price() ),
                                            'display_price' => wc_price( $_product->get_price() ),
                                            'desc'          => $p->post_excerpt ? wp_strip_all_tags( $p->post_excerpt ) : ( $p->post_content ? wp_strip_all_tags( wp_trim_words( $p->post_content, 12 ) ) : __( 'No description provided.', 'subito-student-portal' ) ),
                                            'emoji'         => '🎁',
                                        );
                                    }
                                }
                            }

                            // Fallback to beautiful high-fidelity default products if no WooCommerce or empty product list
                            if ( empty( $wc_products ) ) {
                                $wc_products = array(
                                    array(
                                        'id'            => 'woo-fallback-1',
                                        'name'          => 'Pro Piano Sustain Pedal',
                                        'price'         => 29.00,
                                        'display_price' => '$29.00',
                                        'desc'          => 'Polished metal pedal with custom polarity switch.',
                                        'emoji'         => '🎹'
                                    ),
                                    array(
                                        'id'            => 'woo-fallback-2',
                                        'name'          => 'Premium Music Folder',
                                        'price'         => 19.05,
                                        'display_price' => '$19.00',
                                        'desc'          => 'Executive gold leather folio with pocket straps.',
                                        'emoji'         => '📁'
                                    ),
                                    array(
                                        'id'            => 'woo-fallback-3',
                                        'name'          => 'Virtual Lesson Token',
                                        'price'         => 45.00,
                                        'display_price' => '$45.00',
                                        'desc'          => 'Book 45 minutes of elite custom virtual faculty reviews.',
                                        'emoji'         => '🎓'
                                    ),
                                    array(
                                        'id'            => 'woo-fallback-4',
                                        'name'          => 'Virtuoso Piano Manual',
                                        'price'         => 16.00,
                                        'display_price' => '$16.00',
                                        'desc'          => 'Famous Hanon handbook with 60 finger dexterity exercises.',
                                        'emoji'         => '📖'
                                    )
                                );
                            }

                            foreach ( $wc_products as $prod ) :
                            ?>
                            <div class="supplies-item-card" data-id="<?php echo esc_attr( $prod['id'] ); ?>" data-name="<?php echo esc_attr( $prod['name'] ); ?>" data-price="<?php echo esc_attr( $prod['price'] ); ?>" style="background:#ffffff; border:1.5px solid #eef1f4; border-radius:16px; padding:18px; display:flex; flex-direction:column; justify-content:space-between; transition:all 0.25s; box-shadow: 0 4px 10px rgba(0,0,0,0.01);">
                                <div>
                                    <div style="font-size:26px; margin-bottom:8px;"><?php echo esc_html( $prod['emoji'] ); ?></div>
                                    <h4 style="font-family:'Poppins', sans-serif; font-weight:600; font-size:13.5px; color:#021B31; margin:0 0 6px 0;"><?php echo esc_html( $prod['name'] ); ?></h4>
                                    <p style="color:#5b6b78; font-size:11px; margin:0 0 12px 0; line-height:1.4;"><?php echo esc_html( $prod['desc'] ); ?></p>
                                </div>
                                <div style="border-top: 1px solid #f0f3f6; padding-top: 12px; margin-top: 8px;">
                                    <div style="font-weight:700; color:#021B31; font-size:14px; margin-bottom:8px;"><?php echo wp_kses_post( $prod['display_price'] ); ?></div>
                                    <button class="add-store-item-btn subito-btn-primary" style="padding:8px 14px; font-size:11px; border-radius:10px; width:100% !important; color:#ffffff !important; box-shadow:none;">Add to Cart</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Right Cart Manager -->
                        <div style="background-color: #ffffff; border: 1.5px solid #eef1f4; border-radius: 18px; padding: 24px;">
                            <!-- STUDENT CART PANEL SUMMARY -->
                            <div id="subito-student-cart-panel" style="display: block !important;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; border-bottom: 1px solid #f0f3f6; padding-bottom: 10px;">
                                    <h3 style="font-family:'Poppins', sans-serif; font-weight:700; font-size:14px; color:#021B31; margin:0; line-height: 1;">🛒 My Active Supplies Cart</h3>
                                    <button id="clear-supplies-cart" style="background:none; border:none; color:#e0495b; font-size:11px; font-weight:600; cursor:pointer; font-family:'Inter',sans-serif; padding: 0;">Clear All</button>
                                </div>
            
                                <!-- Dynamic items list -->
                                <div id="cart-items-container" style="margin-bottom:15px;">
                                    <p class="empty-cart-msg" style="color:#5b6b78; font-size:11.5px; text-align:center; padding:10px 0; margin:0;">Your student shopping cart is currently empty. Click "Add to Cart" above to populate options!</p>
                                </div>
            
                                <!-- Checkout subtotal and CTA -->
                                <div id="cart-actions-block" style="display:none; border-top:1.5px solid #eef1f4; padding-top:14px;">
                                    <div style="display:flex; justify-content:space-between; font-weight:700; font-size:13px; color:#021B31; margin-bottom:12px;">
                                        <span>Estimated Total:</span>
                                        <span id="cart-total-value">$0.00</span>
                                    </div>
                                    <button id="checkout-supplies-cart-btn" class="subito-btn-primary" style="padding:12px; font-size:12px; box-shadow:none; width:100% !important; color:#ffffff !important; border-radius: 10px;">
                                        Check Out & Order Supplies
                                    </button>
                                </div>
                            </div>
            
                            <!-- CHECKOUT ANIMATED SUCCESS DIALOG (Hidden by default) -->
                            <div id="cart-checkout-success-view" style="display:none; text-align:center; padding:16px; background:#eafdf4; border:1.5px solid #29a36a; border-radius:12px;">
                                <div style="font-size:28px; margin-bottom:8px;">🎉</div>
                                <h4 style="font-family:'Poppins', sans-serif; font-weight:700; font-size:14px; color:#167e43; margin:0 0 6px 0;">Order Placed Successfully!</h4>
                                <p style="color:#5b6b78; font-size:12px; margin:0 0 12px 0; line-height:1.5;">Your order <strong id="success-invoice-num">#SUB-8402</strong> has been confirmed. Supplies will be packaged and delivered to your lessons register address.</p>
                                <button id="reset-success-store-view" class="subito-btn-primary" style="padding:6px 16px; font-size:11px; border-radius:8px; background:#167e43 !important; border-color:#167e43 !important; display:inline-flex; width:auto !important; color: #ffffff !important; box-shadow:none;">Shop More</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- TAB CONTENT: PROFILE SETTINGS -->
            <div class="subito-tab-view-element" id="tab-profile" style="display: none;">
                <div style="background-color: #ffffff; border: 1.5px solid #eef1f4; border-radius: 18px; padding: 32px;" class="subito-profile-card-wrapper">
                    <h2 style="font-family:'Poppins', sans-serif; font-weight:700; font-size:18px; margin-bottom:6px; color: #021B31;">My Student Profile</h2>
                    <p style="color:#5b6b78; font-size:13px; margin: 0 0 24px 0; border-bottom: 1px solid #f0f3f6; padding-bottom: 12px;">Manage display information and security options on your private ledger.</p>
                    
                    <div id="profileAlert" class="portal-alert" style="display:none; font-size:13px; padding:10px 14px; margin-bottom:18px; border-radius:8px;"></div>
    
                    <form id="subitoProfileForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="subito_update_profile">
                        <input type="hidden" name="nonce" value="<?php echo esc_attr( $nonce ); ?>">
    
                        <!-- INTERACTIVE AVATAR SELECTION -->
                        <div style="display: flex; align-items: center; gap: 18px; margin-bottom: 24px; background: rgba(2, 27, 49, 0.02); padding: 18px; border-radius: 14px; border: 1.5px dashed #021B31;" class="subito-profile-photo-segment">
                            <div style="position: relative; width: 74px; height: 74px; border-radius: 50%; overflow: hidden; border: 2.5px solid #021B31; background: #ffffff; flex-shrink: 0; cursor:pointer; box-shadow: 0 4px 12px rgba(2,27,49,0.08);" onclick="jQuery('#subito-photo-input').click();">
                                <img id="profile-photo-preview" src="<?php echo esc_url( $profile_photo_url ); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(2, 27, 49, 0.7); text-align: center; color: #ffffff; font-size: 8px; padding: 2px 0; font-weight: 600; font-family: 'Inter', sans-serif;">CHANGE</div>
                            </div>
                            <div style="flex-grow: 1;">
                                <span style="font-size: 13.5px; font-weight: 700; color: #021B31; display: block; margin-bottom: 3px;">Profile Photo Image</span>
                                <span style="font-size: 11px; color: #5b6b78; display: block; margin-bottom: 8px;">PNG, JPG format (Max 2MB)</span>
                                <input type="file" id="subito-photo-input" name="profile_photo" accept="image/*" style="display:none;" onchange="const reader = new FileReader(); reader.onload = function(e){ jQuery('#profile-photo-preview').attr('src', e.target.result); jQuery('.header-profile-avatar').attr('src', e.target.result); }; reader.readAsDataURL(this.files[0]);">
                                <button type="button" class="subito-btn-primary" style="padding:6px 14px; font-size:11px; background:transparent !important; color:#021B31 !important; border:1px solid #021B31 !important; width:auto !important; display:inline-flex; box-shadow:none; border-radius:8px; line-height:1;" onclick="jQuery('#subito-photo-input').click();">Upload File</button>
                            </div>
                        </div>
    
                        <div style="margin-bottom:18px;">
                            <label style="font-size:12.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">Full Name</label>
                            <input type="text" name="fullname" value="<?php echo esc_attr( $display_name ); ?>" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; color:#021B31; background: #fafafa;" required>
                        </div>
    
                        <div style="margin-bottom:18px;">
                            <label style="font-size:12.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">Email Address (Account Username - Locked)</label>
                            <input type="email" value="<?php echo esc_attr( $user_email ); ?>" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; background:#f5f7f9; color:#a4b2be; cursor:not-allowed;" readonly>
                        </div>
    
                        <div style="margin-bottom:18px;">
                            <label style="font-size:12.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo esc_attr( $phone ); ?>" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; color:#021B31; background: #fafafa;">
                        </div>
    
                        <div style="margin-bottom:18px;">
                            <label style="font-size:12.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">Billing Address</label>
                            <textarea name="address" rows="2" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; color:#021B31; resize:none; font-family:'Inter', sans-serif; background: #fafafa;"><?php echo esc_textarea( $address ); ?></textarea>
                        </div>
    
                        <div style="margin-bottom:24px; border-top: 1.5px solid #eef1f4; padding-top: 20px; margin-top:20px;">
                            <span style="font-size:12.5px; font-weight:700; color:#021B31; text-transform:uppercase; display:block; margin-bottom:14px; letter-spacing: 0.5px;">🔑 Log In Security Option</span>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;" class="subito-profile-password-cols">
                                <div style="margin-bottom:12px;">
                                    <label style="font-size:11.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">New Password (Optional)</label>
                                    <input type="password" name="new_password" placeholder="Leave empty to keep current" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; color:#021B31; background: #fafafa;">
                                </div>
                                <div style="margin-bottom:12px;">
                                    <label style="font-size:11.5px; font-weight:600; color:#5b6b78; margin-bottom:6px; display:block;">Confirm Password</label>
                                    <input type="password" name="confirm_password" placeholder="Confirm your new password" style="width:100%; padding:11px 14px; border: 1.5px solid #eef1f4; border-radius:10px; font-size:13.5px; color:#021B31; background: #fafafa;">
                                </div>
                            </div>
                        </div>
    
                        <button type="submit" class="subito-btn-primary" id="profileSubmitBtn" style="padding:13px; font-size:13.5px; box-shadow:none; color:#ffffff !important; border-radius:10px;">
                            Update Profile Settings
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
        
    </div>
    
</div>

<script>
/**
 * Tab switcher specifically crafted for Subito Pitch.io design.
 */
function subitoNavigateToTab(tabId) {
    // 1. Hide all tab content elements
    jQuery('.subito-tab-view-element').hide();
    
    // 2. Show selected active tab element
    jQuery('#tab-' + tabId).show();
    
    // 3. Update Sidebar Nav Items active state
    jQuery('.subito-sidebar-nav-tab').removeClass('subito-active');
    jQuery('.subito-sidebar-nav-tab[data-tab-id="' + tabId + '"]').addClass('subito-active');
    
    // 4. Update core content header title
    var displayNames = {
        'dashboard': 'Dashboard',
        'store': 'Supplies Store',
        'orders': 'My Orders & Downloads',
        'profile': 'Profile Settings'
    };
    jQuery('#subito-dynamic-header-title').text(displayNames[tabId] || 'Dashboard');
}

// On document load, check if the URL specifies opening a specific tab or after completed order redirect
jQuery(document).ready(function($) {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('order_completed') === 'true' || urlParams.get('view_tab') === 'orders') {
        subitoNavigateToTab('orders');
        
        // Quietly clear the query parameters to tidy up the browser URL bar
        if (window.history && window.history.replaceState) {
            const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
            window.history.replaceState({ path: cleanUrl }, '', cleanUrl);
        }
    }
});
</script>

