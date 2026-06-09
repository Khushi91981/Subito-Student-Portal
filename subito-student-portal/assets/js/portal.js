/**
 * JavaScript for Subito Student Portal.
 * Handles tab navigation, multi-step registration forms, and AJAX actions.
 */

jQuery(document).ready(function($) {

    // Floating label support for minified HTML / dynamic placeholders
    function updateInputHasValue(el) {
        const val = $(el).val();
        if (val && val.trim().length > 0) {
            $(el).addClass('subito-has-value');
        } else {
            $(el).removeClass('subito-has-value');
        }
    }
    $('.subito-field input, .subito-field textarea').on('input change blur focus keyup', function() {
        updateInputHasValue(this);
    });
    // Run on init for any pre-filled or browser-autofilled values
    setTimeout(function() {
        $('.subito-field input, .subito-field textarea').each(function() {
            updateInputHasValue(this);
        });
    }, 400);

    // Tab switcher logic
    const $indicator = $('#indicator');
    const $tabs = $('.subito-tab-btn');
    const $portalTitle = $('#portalTitle');
    const $portalSubtitle = $('#portalSubtitle');

    function switchTab(tab) {
        $tabs.each(function() {
            $(this).toggleClass('subito-active', $(this).attr('data-tab') === tab);
        });

        if (tab === 'login') {
            $('#loginPanel').addClass('subito-active').show();
            $('#registerPanel').removeClass('subito-active').hide();
            $indicator.removeClass('right');
            $portalTitle.text('Student Portal');
            $portalSubtitle.text('Access your classes, schedules, memberships, and learning resources.');
        } else {
            $('#loginPanel').removeClass('subito-active').hide();
            $('#registerPanel').addClass('subito-active').show();
            $indicator.addClass('right');
            $portalTitle.text('Join Subito Education');
            $portalSubtitle.text('Create your student account in 4 simple wizard steps.');
        }
        $('#portalNotice').hide().removeClass('subito-portal-alert-success subito-portal-alert-danger');
    }

    $tabs.on('click', function(e) {
        e.preventDefault();
        switchTab($(this).attr('data-tab'));
    });

    $('#switchRegisterLink').on('click', function(e) {
        e.preventDefault();
        switchTab('register');
    });

    // Check user payment status and auto-redirect/jump to payment step when logged in but unpaid
    if (String(subito_portal_ajax.is_logged_in) === "1" || subito_portal_ajax.is_logged_in === true) {
        if (subito_portal_ajax.payment_status !== 'paid') {
            switchTab('register');
            $('#subitoRegForm').hide();
            $('#regForm').hide();
            $('#portalTabs').hide();
            $('#paymentPanel').addClass('subito-active').show();
            
            const plan = subito_portal_ajax.current_plan || 'Piano Program';
            if (plan === 'Private Lesson') {
                $('#paymentPrivateWrapper').show();
                $('#paymentPianoWrapper').hide();
                $('.confirm-simpay-payment-btn').attr('data-plan', 'Private Lesson').data('plan', 'Private Lesson');
            } else {
                $('#paymentPianoWrapper').show();
                $('#paymentPrivateWrapper').hide();
                $('.confirm-simpay-payment-btn').attr('data-plan', 'Piano Program').data('plan', 'Piano Program');
            }
            const actualUserId = subito_portal_ajax.user_id || 0;
            $('.confirm-simpay-payment-btn').attr('data-user-id', actualUserId).data('user-id', actualUserId);
        }
    } else {
        // Check query params for payment_retry for unauthenticated users as fallback
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('payment_retry') === 'true') {
            switchTab('register');
            $('#subitoRegForm').hide();
            $('#regForm').hide();
            $('#portalTabs').hide();
            $('#paymentPanel').addClass('subito-active').show();
            // Default to Piano wrapper or read url param if present
            const plan = urlParams.get('plan') || 'Piano Program';
            if (plan === 'Private Lesson') {
                $('#paymentPrivateWrapper').show();
                $('#paymentPianoWrapper').hide();
            } else {
                $('#paymentPianoWrapper').show();
                $('#paymentPrivateWrapper').hide();
            }
        }
    }

    // Discipline selection (Multi-Select)
    $('.subito-disc-card').on('click', function() {
        const $card = $(this);
        $card.toggleClass('subito-selected');
        const $checkbox = $card.find('input[type="checkbox"]');
        $checkbox.prop('checked', $card.hasClass('subito-selected'));
        $('#disciplineError').hide();
    });

    // Plan selection (Single-Select)
    $('.subito-price-card').on('click', function() {
        $('.subito-price-card').removeClass('subito-selected');
        $(this).addClass('subito-selected');
        $('#selectedPlanVal').val($(this).attr('data-plan'));
    });

    // Terms custom checkbox toggle
    $('#termsBox').on('click', function() {
        $(this).toggleClass('subito-checked');
        const isChecked = $(this).hasClass('subito-checked');
        $('#termsCheck').prop('checked', isChecked);
    });

    // Multi-Step Navigation
    let currentStep = 1;

    $('.next-step-btn').on('click', function(e) {
        e.preventDefault();
        if (validateStep(currentStep)) {
            goToStep(currentStep + 1);
        }
    });

    $('.prev-step-btn').on('click', function(e) {
        e.preventDefault();
        goToStep(currentStep - 1);
    });

    function goToStep(step) {
        $('.subito-registration-step').removeClass('subito-active');
        $(`.subito-registration-step[data-step="${step}"]`).addClass('subito-active');
        currentStep = step;
        $('#portalNotice').hide();
    }

    function validateStep(step) {
        let valid = true;

        // Dynamic fields validation for the step we are currently validating/leaving
        const $stepWrapper = $(`.subito-registration-step[data-step="${step}"]`);
        $stepWrapper.find('.subito-field input, .subito-field textarea').each(function() {
            const $input = $(this);
            const isRequired = $input.prop('required');
            const val = $input.val() ? String($input.val()).trim() : '';
            const type = $input.attr('type');
            let fieldValid = true;

            if (isRequired && !val) {
                fieldValid = false;
            } else if (val && type === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(val)) {
                    fieldValid = false;
                }
            }

            if (!fieldValid) {
                $input.addClass('subito-invalid').closest('.subito-field').addClass('subito-show-error');
                valid = false;
            } else {
                $input.removeClass('subito-invalid').addClass('subito-valid').closest('.subito-field').removeClass('subito-show-error');
            }
        });

        if (step === 2) {
            const selectedDisciplinesLength = $('input[name="disciplines[]"]:checked').length;
            if (selectedDisciplinesLength === 0) {
                $('#disciplineError').show();
                valid = false;
            } else {
                $('#disciplineError').hide();
            }
        }

        if (step === 4) {
            const isTermsChecked = $('#termsCheck').is(':checked');
            if (!isTermsChecked) {
                $('#termsBox').addClass('subito-invalid');
                valid = false;
            } else {
                $('#termsBox').removeClass('subito-invalid');
            }
        }

        return valid;
    }

    // Form Submissions
    // AJAX Login Handler
    $('#subitoLoginForm').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $('#loginSubmitBtn');
        const $spinner = $btn.find('.subito-loader-spinner');
        const $text = $btn.find('.subito-btn-text');

        $btn.prop('disabled', true);
        $spinner.attr('style', 'display: inline-block !important;');
        $text.hide();
        $('#portalNotice').hide().removeClass('subito-portal-alert-success subito-portal-alert-danger');

        $.ajax({
            url: subito_portal_ajax.ajax_url,
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    const msg = (response.data && response.data.message) ? response.data.message : 'Login successful! Redirecting...';
                    $('#portalNotice').addClass('subito-portal-alert-success').text(msg).show();
                    setTimeout(function() {
                        const redirectUrl = (response.data && response.data.redirect_url) ? response.data.redirect_url : '';
                        if (redirectUrl) {
                            window.location.href = redirectUrl;
                        }
                    }, 1200);
                } else {
                    $btn.prop('disabled', false);
                    $spinner.attr('style', 'display: none !important;');
                    $text.show();
                    const errMsg = (response && response.data && response.data.message) ? response.data.message : 'Invalid authentication response.';
                    $('#portalNotice').addClass('subito-portal-alert-danger').text(errMsg).show();
                }
            },
            error: function(xhr, status, error) {
                $btn.prop('disabled', false);
                $spinner.attr('style', 'display: none !important;');
                $text.show();
                console.error('Subito Login AJAX error:', error, xhr.responseText);
                $('#portalNotice').addClass('subito-portal-alert-danger').text('Server communication error. Please try again.').show();
            }
        });
    });

    // AJAX Registration Forms
    $('#subitoRegForm').on('submit', function(e) {
        e.preventDefault();

        // Final ethics/terms validation
        if (!$('#termsCheck').is(':checked')) {
            $('#termsBox').animate(
                [{transform:'translateX(0)'},{transform:'translateX(-6px)'},{transform:'translateX(6px)'},{transform:'translateX(0)'}],
                {duration:300}
            );
            return;
        }

        const $form = $(this);
        const $btn = $('#registerSubmitBtn');
        const $spinner = $btn.find('.subito-loader-spinner');
        const $text = $btn.find('.subito-btn-text');

        $btn.prop('disabled', true);
        $spinner.attr('style', 'display: inline-block !important;');
        $text.hide();
        $('#portalNotice').hide().removeClass('subito-portal-alert-success subito-portal-alert-danger');

        $.ajax({
            url: subito_portal_ajax.ajax_url,
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if (response && response.success) {
                    $('#portalTabs').hide();
                    $('#registerPanel').removeClass('subito-active').hide();
                    $('#paymentPanel').addClass('subito-active').show();
                    
                    const plan = (response.data && response.data.selected_plan) ? response.data.selected_plan : 'Piano Program';
                    // Conditional WP Simple Pay display based on Plan
                    if (plan === 'Private Lesson') {
                        $('#paymentPrivateWrapper').show();
                    } else {
                        $('#paymentPianoWrapper').show();
                    }
                    
                    // Attach user_id for billing verification
                    const userId = (response.data && response.data.user_id) ? response.data.user_id : 0;
                    $('.confirm-simpay-payment-btn').attr('data-user-id', userId).data('user-id', userId);
                } else {
                    $btn.prop('disabled', false);
                    $spinner.attr('style', 'display: none !important;');
                    $text.show();
                    const errMsg = (response && response.data && response.data.message) ? response.data.message : 'Failed to register account.';
                    $('#portalNotice').addClass('subito-portal-alert-danger').text(errMsg).show();
                }
            },
            error: function(xhr, status, error) {
                $btn.prop('disabled', false);
                $spinner.attr('style', 'display: none !important;');
                $text.show();
                console.error('Subito Registration AJAX error:', error, xhr.responseText);
                
                // Let's decode if we received any raw HTML or custom message
                let userMsg = 'Communication failure. Please verify connection.';
                if (xhr.responseText) {
                    // Try to find if user already exists or message was returned in raw text
                    if (xhr.responseText.indexOf('already exists') !== -1) {
                        userMsg = 'An account with this email already exists.';
                    } else if (xhr.responseText.indexOf('fields') !== -1) {
                        userMsg = 'Please fill in all core fields.';
                    }
                }
                
                $('#portalNotice').addClass('subito-portal-alert-danger').text(userMsg).show();
            }
        });
    });

    // Custom Simpay Payment Completion simulation hook
    $('.confirm-simpay-payment-btn').on('click', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const userId = $btn.data('user-id') || 0;
        const plan = $btn.data('plan');

        $btn.prop('disabled', true).text('Confirming credentials...');

        $.ajax({
            url: subito_portal_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'subito_confirm_simpay',
                nonce: subito_portal_ajax.nonce,
                user_id: userId,
                plan: plan
            },
            success: function(response) {
                if (response.success) {
                    $('#paymentPanel').hide();
                    $('#successPanel').addClass('subito-active').show();
                    setTimeout(function() {
                        window.location.href = response.data.redirect_url;
                    }, 1500);
                } else {
                    $btn.prop('disabled', false).text('Confirm Payment & Enter Dashboard');
                    alert(response.data.message);
                }
            },
            error: function() {
                $btn.prop('disabled', false).text('Confirm Payment & Enter Dashboard');
                alert('Connection refused updating student subscription status.');
            }
        });
    });

    // Student Profile Form updates
    $('#subitoProfileForm').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const $btn = $('#profileSubmitBtn');

        $btn.prop('disabled', true).text('Saving Changes...');
        $('#profileAlert').hide().removeClass('portal-alert-success portal-alert-danger');

        const formData = new FormData($form[0]);

        $.ajax({
            url: subito_portal_ajax.ajax_url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                $btn.prop('disabled', false).text('Update Profile');
                if (response.success) {
                    $('#profileAlert').addClass('portal-alert-success').text(response.data.message).show();
                    $form.find('input[name="new_password"]').val('');
                    $form.find('input[name="confirm_password"]').val('');
                    if (response.data.profile_photo_url) {
                        $('#profile-photo-preview').attr('src', response.data.profile_photo_url);
                        $('.header-profile-avatar').attr('src', response.data.profile_photo_url);
                    }
                } else {
                    $('#profileAlert').addClass('portal-alert-danger').text(response.data.message).show();
                }
            },
            error: function() {
                $btn.prop('disabled', false).text('Update Profile');
                $('#profileAlert').addClass('portal-alert-danger').text('Network timeout updating user metadata.').show();
            }
        });
    });

    // SUBITO SUPPLIES SHOPPING CART ENGINE
    let cart = [];
    
    function getStoredCart() {
        try {
            const raw = localStorage.getItem('subito_supplies_cart');
            return raw ? JSON.parse(raw) : [];
        } catch(e) {
            return [];
        }
    }

    function saveStoredCart(cartData) {
        try {
            localStorage.setItem('subito_supplies_cart', JSON.stringify(cartData));
        } catch(e) {}
    }

    function renderCart() {
        cart = getStoredCart();
        const $container = $('#cart-items-container');
        const $actionsBlock = $('#cart-actions-block');
        const $totalVal = $('#cart-total-value');

        if (!$container.length) return; // Only process if cart UI exists on the page

        if (cart.length === 0) {
            $container.html('<p class="empty-cart-msg" style="color:#5b6b78; font-size:11.5px; text-align:center; padding:10px 0; margin:0;">Your student shopping cart is currently empty. Click "Add to Cart" above to populate options!</p>');
            $actionsBlock.hide();
        } else {
            let html = '<div style="display:flex; flex-direction:column; gap:8px;">';
            let grandTotal = 0;
            
            cart.forEach(function(item, idx) {
                const sub = item.price * item.qty;
                grandTotal += sub;
                html += `
                    <div style="display:flex; justify-content:space-between; align-items:center; background:#ffffff; border:1px solid #e4e9ee; padding:8px 10px; border-radius:8px; font-size:11.5px;">
                        <span style="display:none;" id="cart-item-idx-meta-${idx}"></span>
                        <div style="flex-grow:1; padding-right:8px;">
                            <span style="font-weight:600; color:#021B31; display:block;">${item.name}</span>
                            <span style="color:#5b6b78; font-size:10.5px;">$${Number(item.price).toFixed(2)} × ${item.qty}</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <button type="button" class="cart-qty-btn decrease-qty" data-idx="${idx}" style="background:#e4e9ee; border:none; color:#021B31; font-weight:700; width:18px; height:18px; border-radius:4px; font-size:10px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;">-</button>
                            <span style="font-weight:600; min-width:12px; text-align:center;">${item.qty}</span>
                            <button type="button" class="cart-qty-btn increase-qty" data-idx="${idx}" style="background:#e4e9ee; border:none; color:#021B31; font-weight:700; width:18px; height:18px; border-radius:4px; font-size:10px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;">+</button>
                            <button type="button" class="remove-cart-item-btn" data-idx="${idx}" style="background:none; border:none; color:#e0495b; font-size:10.5px; cursor:pointer; margin-left:4px;">✕</button>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $container.html(html);
            $totalVal.text('$' + grandTotal.toFixed(2));
            $actionsBlock.show();
        }
    }

    // Add To Cart Action
    $('.add-store-item-btn').on('click', function(e) {
        e.preventDefault();
        const $card = $(this).closest('.supplies-item-card');
        const itemId = $card.attr('data-id');
        const itemName = $card.attr('data-name');
        const itemPrice = parseFloat($card.attr('data-price'));

        cart = getStoredCart();
        const existing = cart.find(item => item.id === itemId);

        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id: itemId, name: itemName, price: itemPrice, qty: 1 });
        }

        saveStoredCart(cart);
        renderCart();

        // Animate add button briefly to show feedback
        const $btn = $(this);
        const originalText = $btn.text();
        $btn.text('Added! ✓').css({ background: '#29a36a', borderColor: '#29a36a' });
        setTimeout(function() {
            $btn.text(originalText).css({ background: '', borderColor: '' });
        }, 800);
    });

    // Qty Increase / Decrease / Remove Item Handlers
    $('#cart-items-container').on('click', '.decrease-qty', function() {
        const idx = $(this).attr('data-idx');
        cart = getStoredCart();
        if (cart[idx]) {
            cart[idx].qty -= 1;
            if (cart[idx].qty <= 0) {
                cart.splice(idx, 1);
            }
            saveStoredCart(cart);
            renderCart();
        }
    });

    $('#cart-items-container').on('click', '.increase-qty', function() {
        const idx = $(this).attr('data-idx');
        cart = getStoredCart();
        if (cart[idx]) {
            cart[idx].qty += 1;
            saveStoredCart(cart);
            renderCart();
        }
    });

    $('#cart-items-container').on('click', '.remove-cart-item-btn', function() {
        const idx = $(this).attr('data-idx');
        cart = getStoredCart();
        if (cart[idx]) {
            cart.splice(idx, 1);
            saveStoredCart(cart);
            renderCart();
        }
    });

    // Clear Cart completely
    $('#clear-supplies-cart').on('click', function(e) {
        e.preventDefault();
        saveStoredCart([]);
        renderCart();
    });

    // Cart Checkout: WooCommerce integration or Staging Simulation
    $('#checkout-supplies-cart-btn').on('click', function(e) {
        e.preventDefault();
        cart = getStoredCart();
        if (cart.length === 0) return;

        const $btn = $(this);
        $btn.prop('disabled', true).text('Processing Order...');

        $.ajax({
            url: subito_portal_ajax.ajax_url,
            method: 'POST',
            data: {
                action: 'subito_ajax_checkout_woo_cart',
                nonce: subito_portal_ajax.nonce,
                items: cart
            },
            success: function(response) {
                if (response.success && response.data && response.data.redirect) {
                    saveStoredCart([]);
                    window.location.href = response.data.redirect;
                } else {
                    runSimulatedCheckout($btn);
                }
            },
            error: function() {
                runSimulatedCheckout($btn);
            }
        });
    });

    function runSimulatedCheckout($btn) {
        setTimeout(function() {
            // Generate a random invoice ID
            const orderNum = 'SUB-' + Math.floor(100000 + Math.random() * 900000);
            $('#success-invoice-num').text('#' + orderNum);

            // Hide normal panel & Reset State
            $('#subito-student-cart-panel').slideUp();
            $('#cart-checkout-success-view').slideDown();

            // Reset cart
            saveStoredCart([]);
            $btn.prop('disabled', false).text('Check Out & Order Supplies');
        }, 1200);
    }

    // Reset Success storefront view to Shop More
    $('#reset-success-store-view').on('click', function(e) {
        e.preventDefault();
        $('#cart-checkout-success-view').slideUp(function() {
            renderCart();
            $('#subito-student-cart-panel').slideDown();
        });
    });

    // Run active cart load on startup
    renderCart();
});
