<?php
/**
 * Template for Subito Student Portal Form (Login and multi-step registration).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'subito_render_form_fields_for_step' ) ) {
    function subito_render_form_fields_for_step( $form_fields, $target_step ) {
        $step_fields = array_filter( $form_fields, function( $field ) use ( $target_step ) {
            $stepVal = isset( $field['step'] ) ? intval( $field['step'] ) : 1;
            return $stepVal === $target_step;
        } );

        if ( empty( $step_fields ) ) {
            return;
        }

        $field_chunks = array_chunk( $step_fields, 2 );
        
        foreach ( $field_chunks as $chunk ) :
        ?>
            <div class="subito-form-row">
                <?php foreach ( $chunk as $field ) : 
                    $key = esc_attr( $field['key'] );
                    $label = esc_html( $field['label'] );
                    $placeholder = esc_attr( ! empty( $field['placeholder'] ) ? $field['placeholder'] : ' ' );
                    $required_attr = ! empty( $field['required'] ) ? 'required' : '';
                    $type = esc_attr( $field['type'] );
                    
                    // Generate field ID
                    $field_id = 'reg_' . $key;
                    
                    $is_textarea = ( $type === 'textarea' );
                    $is_single = ( count( $chunk ) === 1 );
                    $field_classes = 'subito-field';
                    if ( $is_textarea || $is_single ) {
                        $field_classes .= ' subito-field-full';
                    }
                ?>
                    <div class="<?php echo esc_attr( $field_classes ); ?>">
                        <?php if ( $type === 'textarea' ) : ?>
                            <textarea class="subito-textarea-field" name="<?php echo $key; ?>" id="<?php echo $field_id; ?>" placeholder="<?php echo $placeholder; ?>" <?php echo $required_attr; ?>></textarea>
                        <?php else : ?>
                            <input type="<?php echo $type; ?>" name="<?php echo $key; ?>" id="<?php echo $field_id; ?>" placeholder="<?php echo $placeholder; ?>" <?php echo $required_attr; ?>>
                        <?php endif; ?>
                        <label for="<?php echo $field_id; ?>"><?php echo $label; ?></label>
                        <?php if ( ! empty( $field['required'] ) ) : ?>
                            <div class="subito-err-msg" id="<?php echo $field_id; ?>Error">
                                <?php if ( $type === 'email' ) : ?>
                                    Please enter a valid email address.
                                <?php else : ?>
                                    This field is required.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php 
        endforeach;
    }
}

$nonce = wp_create_nonce( 'subito_portal_nonce_action' );
$form_fields = Subito_Student_Portal::get_default_form_fields();
?>

<div class="subito-portal-container">
    <div class="subito-auth-card">
        <!-- HEADER -->
        <div class="subito-auth-header">
            <img src="https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png" alt="Subito Education" class="subito-brand-logo" style="max-height: 50px; margin: 0 auto 16px; display: block; object-fit: contain;" />
            <h1 id="portalTitle">Student Portal</h1>
            <p id="portalSubtitle">Access your classes, schedules, memberships, and learning resources.</p>
        </div>

        <!-- TABS (HIDDEN WHEN IN PAYMENT OR SUCCESS STAGE) -->
        <div class="subito-tabs-wrapper" id="portalTabs">
            <div class="subito-tabs">
                <div class="subito-tab-indicator" id="indicator"></div>
                <div class="subito-tab-btn subito-active" data-tab="login" role="button" tabindex="0">Login</div>
                <div class="subito-tab-btn" data-tab="register" role="button" tabindex="0">Create Account</div>
            </div>
        </div>

        <!-- NOTIFICATION CONTAINER -->
        <div id="portalNotice" class="subito-portal-alert" style="display:none;"></div>

        <!-- LOGIN PANEL -->
        <div class="subito-panel subito-active" id="loginPanel">
            <form id="subitoLoginForm" method="POST">
                <input type="hidden" name="action" value="subito_ajax_login">
                <input type="hidden" name="nonce" value="<?php echo esc_attr( $nonce ); ?>">
                
                <div class="subito-field">
                    <input type="email" name="email" id="loginEmail" placeholder=" " required>
                    <label for="loginEmail">Email Address</label>
                    <div class="subito-err-msg">Please enter a valid email.</div>
                </div>
                
                <div class="subito-field">
                    <input type="password" name="password" id="loginPass" placeholder=" " required>
                    <label for="loginPass">Password</label>
                    <div class="subito-err-msg">Password is required.</div>
                </div>
                
                <div class="subito-login-extras">
                    <a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="subito-link">Forgot Password?</a>
                </div>
                
                <button type="submit" class="subito-btn-primary" id="loginSubmitBtn">
                    <span class="subito-btn-text">Login to Dashboard</span>
                    <span class="subito-loader-spinner" style="display:none;"></span>
                </button>
                
                <p class="subito-footer-text">New student? <a href="#" class="subito-link" id="switchRegisterLink">Create your account.</a></p>
            </form>
        </div>

        <!-- REGISTER PANEL -->
        <div class="subito-panel" id="registerPanel">
            <form id="subitoRegForm" method="POST">
                <input type="hidden" name="action" value="subito_ajax_register">
                <input type="hidden" name="nonce" value="<?php echo esc_attr( $nonce ); ?>">

                <!-- STEP 1: Personal Information -->
                <div class="subito-registration-step subito-active" data-step="1">
                    <div class="subito-section-title"><span class="subito-num">1</span> Personal Information</div>
                    
                    <?php subito_render_form_fields_for_step( $form_fields, 1 ); ?>
                    
                    <div class="subito-step-navigation">
                        <div></div>
                        <button type="button" class="subito-btn-primary next-step-btn" style="max-width:240px;">Next Step →</button>
                    </div>
                </div>

                <!-- STEP 2: Discipline Selection -->
                <div class="subito-registration-step" data-step="2">
                    <div class="subito-section-title"><span class="subito-num">2</span> Discipline Selection</div>
                    <p style="font-size:14px; color:#5b6b78; margin-bottom:18px;">Which instrument(s) do you want to learn? Select at least one:</p>
                    
                    <div class="subito-discipline-grid">
                        <div class="subito-disc-card" data-val="Piano">
                            <input type="checkbox" name="disciplines[]" value="Piano" style="display:none;">
                            <span class="subito-icon">🎹</span>
                            <span class="subito-name">Piano</span>
                        </div>
                        <div class="subito-disc-card" data-val="Violin">
                            <input type="checkbox" name="disciplines[]" value="Violin" style="display:none;">
                            <span class="subito-icon">🎻</span>
                            <span class="subito-name">Violin</span>
                        </div>
                        <div class="subito-disc-card" data-val="Drums">
                            <input type="checkbox" name="disciplines[]" value="Drums" style="display:none;">
                            <span class="subito-icon">🥁</span>
                            <span class="subito-name">Drums</span>
                        </div>
                    </div>
                    <div class="subito-err-msg" id="disciplineError" style="margin-top:12px; font-weight:500;">Please select at least one discipline to proceed.</div>

                    <?php subito_render_form_fields_for_step( $form_fields, 2 ); ?>

                    <div class="subito-step-navigation" style="margin-top:28px;">
                        <button type="button" class="subito-btn-secondary prev-step-btn">← Back</button>
                        <button type="button" class="subito-btn-primary next-step-btn" style="max-width:240px;">Next Step →</button>
                    </div>
                </div>

                <!-- STEP 3: Choose Plan -->
                <div class="subito-registration-step" data-step="3">
                    <div class="subito-section-title"><span class="subito-num">3</span> Choose Your Plan</div>
                    <input type="hidden" name="selected_plan" id="selectedPlanVal" value="Piano Program">
                    
                    <div class="subito-pricing-grid">
                        <!-- Plan Option 1 -->
                        <div class="subito-price-card subito-highlight subito-selected" data-plan="Piano Program">
                            <span class="subito-badge">Most Popular</span>
                            <h3>Piano Program</h3>
                            <div class="subito-price-amount">$97<span>/month</span></div>
                            <ul>
                                <li>Weekly Live Lessons</li>
                                <li>Group Classes</li>
                                <li>Expert Instructors</li>
                                <li>Progress Tracking</li>
                                <li>Structured Curriculum</li>
                            </ul>
                        </div>
                        
                        <!-- Plan Option 2 -->
                        <div class="subito-price-card" data-plan="Private Lesson">
                            <h3>Private Lesson</h3>
                            <div class="subito-price-amount">$67<span>/lesson</span></div>
                            <ul>
                                <li>One-to-One Instruction</li>
                                <li>Personalized Learning</li>
                                <li>Flexible Scheduling</li>
                                <li>Expert Instructors</li>
                            </ul>
                        </div>
                    </div>

                    <?php subito_render_form_fields_for_step( $form_fields, 3 ); ?>

                    <div class="subito-step-navigation" style="margin-top:28px;">
                        <button type="button" class="subito-btn-secondary prev-step-btn">← Back</button>
                        <button type="button" class="subito-btn-primary next-step-btn" style="max-width:240px;">Continue →</button>
                    </div>
                </div>

                <!-- STEP 4: Terms & Conditions -->
                <div class="subito-registration-step" data-step="4">
                    <div class="subito-section-title"><span class="subito-num">4</span> Terms & Conditions</div>

                    <?php subito_render_form_fields_for_step( $form_fields, 4 ); ?>

                    <div class="subito-terms" style="margin-top: 30px; margin-bottom: 30px;">
                        <div class="subito-checkbox" id="termsBox">
                            <input type="checkbox" id="termsCheck" style="display:none;">
                            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        <p>I agree to the <a href="https://m9x.fc6.myftpupload.com/terms/" target="_blank" rel="noopener noreferrer" class="subito-link">Terms &amp; Conditions</a> and <a href="https://m9x.fc6.myftpupload.com/code-of-ethics/" target="_blank" rel="noopener noreferrer" class="subito-link">Code of Ethics</a>.</p>
                    </div>

                    <div class="subito-step-navigation">
                        <button type="button" class="subito-btn-secondary prev-step-btn">← Back</button>
                        <button type="submit" class="subito-btn-primary" id="registerSubmitBtn">
                            <span class="subito-btn-text">Create Account →</span>
                            <span class="subito-loader-spinner" style="display:none;"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- STEP 5: SECURE PAYMENT GATEWAY (INSIDE PORTAL) -->
        <div class="subito-panel" id="paymentPanel">
            <div class="subito-success-header" style="text-align: center; margin-bottom: 26px;">
                <div class="subito-success-icon subito-animate-pop" style="margin-bottom:12px;"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
                <h2>Account Created!</h2>
                <p style="color:#5b6b78; font-size:14px; margin-top:4px;">A password setup email has been dispatched. Please finish your secure billing step below to enter your dashboard.</p>
            </div>

            <!-- Piano Program Form Integration -->
            <div class="subito-payment-selection-wrapper" id="paymentPianoWrapper" style="display:none;">
                <div class="subito-price-card subito-highlight" style="max-width:540px; margin: 0 auto 30px; cursor:default;">
                    <h3>Piano Program Enrollment</h3>
                    <div class="subito-price-amount">$97<span>/month</span></div>
                    <ul style="border-bottom:1px solid #e4e9ee; padding-bottom:18px; margin-bottom:18px;">
                        <li>✓ Weekly Live Lessons</li>
                        <li>✓ Group Classes</li>
                        <li>✓ Expert Instructors</li>
                        <li>✓ Progress Tracking</li>
                        <li>✓ Structured Curriculum</li>
                    </ul>
                    
                    <!-- WP Simple Pay Shortcode with conditional visual flow simulator hooks -->
                    <div class="subito-simplepay-shortcode-container">
                        <?php echo do_shortcode( '[simpay id="67732"]' ); ?>
                        
                        <!-- Automated AJAX Checkout Stimulator Hook -->
                        <div class="subito-simulated-payment-trigger" style="margin-top:20px; border-top:1px dashed #e4e9ee; padding-top:15px; text-align:center;">
                            <p style="font-size:12px; color:#5b6b78; margin-bottom:10px;">WordPress Sandbox Simulated Payment Button:</p>
                            <button type="button" class="subito-btn-primary confirm-simpay-payment-btn" data-plan="Piano Program">Confirm Payment & Enter Dashboard</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Private Lesson Form Integration -->
            <div class="subito-payment-selection-wrapper" id="paymentPrivateWrapper" style="display:none;">
                <div class="subito-price-card subito-highlight" style="max-width:540px; margin: 0 auto 30px; cursor:default;">
                    <h3>Private Lesson Coaching</h3>
                    <div class="subito-price-amount">$67<span>/lesson</span></div>
                    <ul style="border-bottom:1px solid #e4e9ee; padding-bottom:18px; margin-bottom:18px;">
                        <li>✓ One-to-One Instruction</li>
                        <li>✓ Personalized Learning</li>
                        <li>✓ Flexible Scheduling</li>
                        <li>✓ Expert Instructors</li>
                    </ul>
                    
                    <!-- WP Simple Pay Shortcode with conditional visual flow simulator hooks -->
                    <div class="subito-simplepay-shortcode-container">
                        <?php echo do_shortcode( '[simpay id="67735"]' ); ?>
                        
                        <!-- Automated AJAX Checkout Stimulator Hook -->
                        <div class="subito-simulated-payment-trigger" style="margin-top:20px; border-top:1px dashed #e4e9ee; padding-top:15px; text-align:center;">
                            <p style="font-size:12px; color:#5b6b78; margin-bottom:10px;">WordPress Sandbox Simulated Payment Button:</p>
                            <button type="button" class="subito-btn-primary confirm-simpay-payment-btn" data-plan="Private Lesson">Confirm Payment & Enter Dashboard</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUCCESS STATE -->
        <div class="subito-panel subito-text-center subito-success" id="successPanel">
            <div class="subito-success-icon subito-animate-pop"><svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg></div>
            <h2>Welcome to Subito Education!</h2>
            <p>Your subscription is fully active. Loading your student dashboard...</p>
        </div>
    </div>
</div>
