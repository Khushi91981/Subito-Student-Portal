<?php
/**
 * Template Name: Subito WooCommerce Wrapper
 * Description: Custom high-fidelity wrapper template for WooCommerce Cart, Checkout, and Shop pages matching the Student Portal and Dashboard.
 */

// If direct access, exit.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <script>
      // Failsafe to intercept and handle read-only window.fetch assignment errors
      (function() {
        try {
          var _fetch = window.fetch;
          Object.defineProperty(window, 'fetch', {
            get: function() { return _fetch; },
            set: function(v) { _fetch = v; },
            configurable: true,
            enumerable: true
          });
        } catch (e) {
          console.warn("Unable to define window.fetch property setter:", e);
        }
        
        window.addEventListener('error', function(e) {
          if (e && e.message && e.message.indexOf('fetch') !== -1 && (e.message.indexOf('getter') !== -1 || e.message.indexOf('readonly') !== -1)) {
            console.warn("Caught and suppressed window.fetch setter error:", e.message);
            if (e.preventDefault) e.preventDefault();
            if (e.stopPropagation) e.stopPropagation();
            return true;
          }
        }, true);
      })();
    </script>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php wp_head(); ?>
    <style>
        /* Bulletproof important custom properties setup for Beaver Builder isolation */
        :root {
            --subito-primary: #021B31 !important;
            --subito-secondary: #FFFDD0 !important;
            --subito-btn: #09385B !important;
            --subito-btn-hover: #0a4571 !important;
            --subito-white: #ffffff !important;
            --subito-gray-text: #5b6b78 !important;
            --subito-border: #e4e9ee !important;
            --subito-radius-lg: 24px !important;
            --subito-radius-md: 16px !important;
            --subito-radius-sm: 12px !important;
            --subito-shadow: 0 24px 60px -20px rgba(2, 27, 49, 0.25), 0 8px 24px -8px rgba(2, 27, 49, 0.12) !important;

            /* Compatibility prefix-less variables within root scope */
            --primary: #021B31 !important;
            --secondary: #FFFDD0 !important;
            --btn: #09385B !important;
            --btn-hover: #0a4571 !important;
            --white: #ffffff !important;
            --gray-text: #5b6b78 !important;
            --border: #e4e9ee !important;
            --radius-lg: 24px !important;
            --radius-md: 16px !important;
            --radius-sm: 12px !important;
        }

        /* Scoped styles to isolate custom header and footer from Beaver Builder or theme styles */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #021B31 !important;
        }

        .subito-portal-isolation-shell,
        .subito-custom-header,
        .subito-custom-footer {
            box-sizing: border-box !important;
        }

        .subito-portal-isolation-shell *,
        .subito-custom-header *,
        .subito-custom-footer * {
            box-sizing: border-box !important;
            font-family: 'Inter', 'Poppins', sans-serif !important;
        }

        /* Custom Header Styling */
        .subito-custom-header {
            background-color: #FAF8EB !important;
            width: 100% !important;
            padding: 15px 40px !important;
            border-bottom: 2px solid #021B31 !important;
            position: relative !important;
            z-index: 99999 !important;
        }

        .subito-custom-header-container {
            width: 100% !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        @media (max-width: 768px) {
            .subito-custom-header {
                padding: 12px 20px !important;
            }
        }

        .subito-custom-logo-link {
            display: inline-flex !important;
            align-items: center !important;
            text-decoration: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        .subito-custom-logo-img {
            height: 52px !important;
            width: auto !important;
            max-height: 52px !important;
            display: block !important;
            border: none !important;
            outline: none !important;
        }

        .subito-custom-header-nav {
            display: flex !important;
            align-items: center !important;
            gap: 24px !important;
        }

        .subito-custom-header-icons {
            display: flex !important;
            align-items: center !important;
            gap: 16px !important;
        }

        @media (max-width: 1024px) {
            .subito-custom-header-icons-desktop {
                display: none !important;
            }
        }

        .subito-custom-icon-link {
            color: #021B31 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
            transition: color 0.2s ease, transform 0.2s ease !important;
            cursor: pointer !important;
            background: none !important;
            border: none !important;
            box-shadow: none !important;
        }

        .subito-custom-icon-link:hover {
            color: #88c057 !important;
            transform: translateY(-1px) !important;
        }

        .subito-custom-icon {
            width: 18px !important;
            height: 18px !important;
            display: block !important;
        }

        .subito-custom-cta-button {
            background-color: #021B31 !important;
            color: #FAF8EB !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            padding: 10px 22px !important;
            border-radius: 8px !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid #021B31 !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, color 0.2s ease !important;
            cursor: pointer !important;
            white-space: nowrap !important;
            box-shadow: 0 4px 12px rgba(2, 27, 49, 0.1) !important;
        }

        .subito-custom-cta-button:hover {
            background-color: #09385b !important;
            border-color: #09385b !important;
            transform: translateY(-1px) !important;
            color: #ffffff !important;
            text-decoration: none !important;
        }

        .subito-custom-menu-toggle {
            display: none !important;
            background: none !important;
            border: none !important;
            color: #021B31 !important;
            cursor: pointer !important;
            padding: 0 !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: none !important;
        }

        @media (max-width: 1024px) {
            .subito-custom-menu-toggle {
                display: inline-flex !important;
            }
        }

        .subito-custom-mobile-menu {
            display: none;
            flex-direction: column !important;
            width: 100% !important;
            background-color: #FAF8EB !important;
            border-bottom: 2px solid #021B31 !important;
            padding: 15px 20px 20px !important;
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            z-index: 99998 !important;
            box-shadow: 0 8px 16px rgba(2, 27, 49, 0.08) !important;
            gap: 14px !important;
        }

        .subito-custom-mobile-menu.active {
            display: flex !important;
        }

        .subito-custom-mobile-menu-socials {
            display: flex !important;
            gap: 14px !important;
            align-items: center !important;
            margin-top: 10px !important;
            border-top: 1px solid rgba(2, 27, 49, 0.08) !important;
            padding-top: 14px !important;
        }

        /* Footer Column Styling */
        .subito-custom-footer {
            background-color: #021B31 !important;
            color: #FAF8EB !important;
            width: 100% !important;
            padding: 60px 40px 30px !important;
            border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        @media (max-width: 768px) {
            .subito-custom-footer {
                padding: 40px 20px 20px !important;
            }
        }

        .subito-custom-footer-grid {
            max-width: 1200px !important;
            margin: 0 auto !important;
            display: grid !important;
            grid-template-columns: 2fr 1.5fr !important;
            gap: 40px !important;
            padding-bottom: 40px !important;
        }

        @media (max-width: 900px) {
            .subito-custom-footer-grid {
                grid-template-columns: 1fr !important;
                gap: 30px !important;
            }
        }

        .subito-custom-footer-col {
            display: flex !important;
            flex-direction: column !important;
        }

        .subito-custom-footer-logo {
            height: 48px !important;
            width: auto !important;
            max-width: fit-content !important;
            margin-bottom: 18px !important;
            display: inline-block !important;
            border: none !important;
        }

        .subito-custom-footer-text {
            font-size: 14px !important;
            color: #a0aec0 !important;
            line-height: 1.6 !important;
            margin: 0 0 16px 0 !important;
            max-width: 320px !important;
        }

        .subito-custom-footer-title {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 15px !important;
            color: #FAF8EB !important;
            margin: 0 0 16px 0 !important;
            padding-bottom: 6px !important;
            border-bottom: 2px solid #88c057 !important;
            width: fit-content !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .subito-custom-footer-links {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
        }

        .subito-custom-footer-links li {
            margin: 0 !important;
            padding: 0 !important;
            list-style-type: none !important;
        }

        .subito-custom-footer-link {
            color: #cbd5e0 !important;
            text-decoration: none !important;
            font-size: 14px !important;
            transition: color 0.2s ease, padding-left 0.2s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            box-shadow: none !important;
        }

        .subito-custom-footer-link:hover {
            color: #88c057 !important;
            padding-left: 4px !important;
            text-decoration: none !important;
        }

        .subito-custom-footer-socials {
            display: flex !important;
            gap: 12px !important;
            margin-bottom: 16px !important;
        }

        .subito-custom-social-icon-link {
            background-color: rgba(255, 255, 255, 0.06) !important;
            color: #FAF8EB !important;
            width: 36px !important;
            height: 36px !important;
            border-radius: 50% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
            transition: background-color 0.2s ease, transform 0.2s ease, color 0.2s ease !important;
            box-shadow: none !important;
        }

        .subito-custom-social-icon-link:hover {
            background-color: #88c057 !important;
            color: #021B31 !important;
            transform: translateY(-2px) !important;
        }

        .subito-custom-contact-item {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            color: #cbd5e0 !important;
            font-size: 14px !important;
            margin-top: 6px !important;
        }

        .subito-custom-contact-item a {
            color: #cbd5e0 !important;
            text-decoration: none !important;
            transition: color 0.2s ease !important;
        }

        .subito-custom-contact-item a:hover {
            color: #88c057 !important;
        }

        .subito-custom-footer-bottom {
            max-width: 1200px !important;
            margin: 0 auto !important;
            border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
            padding-top: 20px !important;
            margin-top: 20px !important;
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 15px !important;
        }

        .subito-custom-footer-copy {
            font-size: 13px !important;
            color: #a0aec0 !important;
            margin: 0 !important;
        }

        .subito-custom-footer-legal {
            display: flex !important;
            gap: 15px !important;
        }

        .subito-custom-footer-legal a {
            font-size: 13px !important;
            color: #a0aec0 !important;
            text-decoration: none !important;
            transition: color 0.2s ease !important;
        }

        .subito-custom-footer-legal a:hover {
            color: #FAF8EB !important;
        }

        /* ========================================= */
        /* WOOCOMMERCE PREMIUM STYLING OVERRIDES     */
        /* ========================================= */

        .woocommerce-page .subito-custom-outer-card {
            background: #FFFFFF !important;
            border-radius: 20px !important;
            padding: 40px !important;
            box-shadow: 0 12px 40px rgba(2, 27, 49, 0.08) !important;
            border: 1px solid #eef1f4 !important;
            margin-bottom: 40px !important;
            width: 100% !important;
            max-width: 1200px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 768px) {
            .woocommerce-page .subito-custom-outer-card {
                padding: 24px 16px !important;
            }
        }

        /* Custom Modern WooCommerce My Account Grid */
        .woocommerce-account .woocommerce,
        .woocommerce-page .woocommerce {
            display: flex !important;
            flex-direction: row !important;
            gap: 40px !important;
            align-items: start !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 850px) {
            .woocommerce-account .woocommerce,
            .woocommerce-page .woocommerce {
                flex-direction: column !important;
                gap: 24px !important;
                margin: 0 !important;
                padding: 0 !important;
            }
        }

        /* Nav tabs container */
        .woocommerce-account .woocommerce .woocommerce-MyAccount-navigation,
        .woocommerce-account .woocommerce-MyAccount-navigation,
        .woocommerce-MyAccount-navigation {
            width: 25% !important;
            min-width: 260px !important;
            max-width: 320px !important;
            flex-shrink: 0 !important;
            order: 1 !important;
            float: none !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 850px) {
            .woocommerce-account .woocommerce .woocommerce-MyAccount-navigation,
            .woocommerce-account .woocommerce-MyAccount-navigation,
            .woocommerce-MyAccount-navigation {
                width: 100% !important;
                max-width: 100% !important;
            }
        }

        .woocommerce-account .woocommerce-MyAccount-navigation ul,
        .woocommerce-MyAccount-navigation ul {
            list-style: none !important;
            list-style-type: none !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            padding: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 12px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .woocommerce-account .woocommerce-MyAccount-navigation ul li,
        .woocommerce-MyAccount-navigation ul li {
            padding-left: 0 !important;
            padding-right: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            padding: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin: 0 !important;
            list-style-type: none !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .woocommerce-account .woocommerce-MyAccount-navigation ul li a,
        .woocommerce-MyAccount-navigation ul li a {
            display: block !important;
            padding: 16px 20px !important;
            background: #FAF8EB !important;
            border: 1.5px solid #e4e9ee !important;
            border-radius: 12px !important;
            color: #021B31 !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14.5px !important;
            text-decoration: none !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
            box-shadow: none !important;
            box-sizing: border-box !important;
            text-align: left !important;
            width: 100% !important;
        }

        .woocommerce-account .woocommerce-MyAccount-navigation ul li a:hover,
        .woocommerce-MyAccount-navigation ul li a:hover {
            background: #FFFDD0 !important;
            border-color: #021B31 !important;
            color: #021B31 !important;
            transform: translateX(4px) !important;
        }

        .woocommerce-account .woocommerce-MyAccount-navigation ul li.is-active a,
        .woocommerce-MyAccount-navigation ul li.is-active a {
            background: #021B31 !important;
            border-color: #021B31 !important;
            color: #FAF8EB !important;
            box-shadow: 0 8px 20px -8px rgba(2, 27, 49, 0.3) !important;
        }

        /* Right Side Content Container */
        .woocommerce-account .woocommerce .woocommerce-MyAccount-content,
        .woocommerce-account .woocommerce-MyAccount-content,
        .woocommerce-MyAccount-content {
            flex-grow: 1 !important;
            width: 75% !important; /* Balanced relative width */
            order: 2 !important;
            float: none !important;
            margin-top: 0 !important;
            margin-bottom: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            margin: 0 !important;
            background: #ffffff !important;
            border: 1.5px solid #eef1f4 !important;
            border-radius: 16px !important;
            padding: 30px !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 850px) {
            .woocommerce-MyAccount-content {
                width: 100% !important;
            }
        }

        @media (max-width: 600px) {
            .woocommerce-MyAccount-content {
                padding: 18px !important;
            }
        }

        /* ========================================= */
        /* WOOCOMMERCE PRODUCT & SHOP PAGE OVERRIDES  */
        /* ========================================= */
        
        /* Single Product Structure - Flexbox-based to auto-stretch single block if images missing */
        .woocommerce div.product {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            gap: 50px !important;
            margin-top: 20px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 900px) {
            .woocommerce div.product {
                flex-direction: column !important;
                gap: 30px !important;
            }
        }

        /* Product Gallery / Images */
        .woocommerce div.product div.images {
            flex: 1 1 450px !important;
            min-width: 300px !important;
            max-width: 100% !important;
            width: auto !important;
            float: none !important;
            margin: 0 !important;
            box-sizing: border-box !important;
        }

        .woocommerce div.product div.images img {
            border-radius: 16px !important;
            border: 1px solid #eef1f4 !important;
            box-shadow: 0 8px 24px rgba(2, 27, 49, 0.05) !important;
            width: 100% !important;
            height: auto !important;
            object-fit: cover !important;
        }

        /* Product Info Summary */
        .woocommerce div.product div.summary {
            flex: 1 1 450px !important;
            min-width: 300px !important;
            max-width: 100% !important;
            width: auto !important;
            float: none !important;
            margin: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 20px !important;
            box-sizing: border-box !important;
        }

        /* Pricing */
        .woocommerce div.product p.price, 
        .woocommerce div.product span.price {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            color: #021B31 !important;
            font-size: 26px !important;
            margin-bottom: 10px !important;
        }

        .woocommerce div.product p.price ins, 
        .woocommerce div.product span.price ins {
            text-decoration: none !important;
        }

        /* Add to Cart button inside product page wrapper */
        .woocommerce div.product button.single_add_to_cart_button,
        .woocommerce-page div.product button.single_add_to_cart_button {
            width: auto !important;
            min-width: 220px !important;
            padding: 16px 36px !important;
            border-radius: 12px !important;
            font-size: 15px !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin-top: 10px !important;
            background-color: #09385B !important;
            background: #09385B !important;
            color: #ffffff !important;
            border: none !important;
            cursor: pointer !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
            box-shadow: 0 10px 24px -8px rgba(9,56,91,0.4) !important;
        }

        .woocommerce div.product button.single_add_to_cart_button:hover,
        .woocommerce-page div.product button.single_add_to_cart_button:hover {
            background-color: #021B31 !important;
            background: #021B31 !important;
            color: #FFFDD0 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 16px 30px -10px rgba(2,27,49,0.45) !important;
        }

        /* Form alignment inside Product Details */
        .woocommerce div.product form.cart,
        .woocommerce-page div.product form.cart {
            display: flex !important;
            align-items: center !important;
            gap: 16px !important;
            margin-top: 24px !important;
            margin-bottom: 24px !important;
            flex-wrap: wrap !important;
        }

        /* Product tabs and other elements layout */
        .woocommerce-tabs,
        .woocommerce-page .woocommerce-tabs {
            margin-top: 50px !important;
            border-top: 1px solid #eef1f4 !important;
            padding-top: 30px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        .woocommerce-tabs ul.tabs {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 0 20px 0 !important;
            display: flex !important;
            gap: 20px !important;
            border-bottom: 2px solid #e4e9ee !important;
        }

        .woocommerce-tabs ul.tabs li {
            padding: 0 !important;
            margin: 0 !important;
            list-style-type: none !important;
        }

        .woocommerce-tabs ul.tabs li a {
            display: block !important;
            padding: 12px 6px !important;
            font-weight: 600 !important;
            color: #5b6b78 !important;
            border-bottom: 3px solid transparent !important;
            text-decoration: none !important;
            font-size: 14.5px !important;
            font-family: 'Poppins', sans-serif !important;
            margin-bottom: -2px !important;
        }

        .woocommerce-tabs ul.tabs li.active a {
            color: #021B31 !important;
            border-bottom-color: #021B31 !important;
        }

        .woocommerce div.product .woocommerce-tabs .panel {
            padding: 20px 0 !important;
            box-sizing: border-box !important;
        }

        /* Bulletproof clear alignment settings for WooCommerce ordering & count on shop page */
        .woocommerce .woocommerce-ordering,
        .woocommerce-page .woocommerce-ordering {
            float: right !important;
            margin: 0 0 20px 0 !important;
        }
        .woocommerce .woocommerce-result-count,
        .woocommerce-page .woocommerce-result-count {
            float: left !important;
            margin: 0 0 20px 0 !important;
            line-height: 40px !important;
        }

        /* Shop loop products grid layout - overriding WooCommerce's float and column settings fully */
        ul.products,
        .products,
        .woocommerce ul.products,
        .woocommerce-page ul.products {
            clear: both !important;
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)) !important;
            gap: 24px !important;
            width: 100% !important;
            margin: 30px 0 40px 0 !important;
            padding: 0 !important;
            list-style: none !important;
            box-sizing: border-box !important;
        }

        /* Double-float clears */
        ul.products::before,
        ul.products::after,
        .woocommerce ul.products::before,
        .woocommerce ul.products::after {
            display: none !important;
        }

        /* Universal high-end product card styling */
        ul.products li.product,
        .products li.product,
        .woocommerce ul.products[class*="columns-"] li.product,
        .woocommerce-page ul.products[class*="columns-"] li.product,
        .woocommerce ul.products li.product,
        .woocommerce-page ul.products li.product {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            float: none !important;
            background: #ffffff !important;
            border: 1px solid #eef1f4 !important;
            border-radius: 16px !important;
            padding: 24px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            min-height: 420px !important; /* Uniform height ensures buttons match perfectly */
            box-shadow: 0 6px 18px rgba(2, 27, 49, 0.02) !important;
            transition: all 0.25s cubic-bezier(0.16,1,0.3,1) !important;
            position: relative !important;
            box-sizing: border-box !important;
        }

        ul.products li.product:hover,
        .products li.product:hover,
        .woocommerce ul.products li.product:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 12px 30px rgba(2, 27, 49, 0.08) !important;
            border-color: #d1d8df !important;
        }

        ul.products li.product img,
        .products li.product img,
        .woocommerce ul.products li.product img {
            border-radius: 10px !important;
            margin-bottom: 16px !important;
            width: 100% !important;
            height: 180px !important;
            object-fit: cover !important;
            display: block !important;
        }

        ul.products li.product .woocommerce-loop-product__title,
        .products li.product .woocommerce-loop-product__title,
        .woocommerce ul.products li.product .woocommerce-loop-product__title {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            font-size: 15.5px !important;
            color: #021B31 !important;
            margin-bottom: 8px !important;
            padding: 0 !important;
            line-height: 1.35 !important;
            text-align: center !important;
        }

        /* Prevent product titles inside the grid loop from getting double underlined by global h2 rules */
        ul.products li.product h2::after,
        ul.products li.product .woocommerce-loop-product__title::after,
        .products li.product h2::after,
        .woocommerce ul.products li.product h2::after,
        .woocommerce ul.products li.product .woocommerce-loop-product__title::after {
            content: none !important;
            display: none !important;
        }

        ul.products li.product .price,
        .products li.product .price,
        .woocommerce ul.products li.product .price {
            margin-bottom: 16px !important;
            color: #09385B !important;
            font-size: 14.5px !important;
            font-weight: 700 !important;
            display: block !important;
            text-align: center !important;
        }

        ul.products li.product .woocommerce-LoopProduct-link,
        .products li.product .woocommerce-LoopProduct-link,
        .woocommerce ul.products li.product .woocommerce-LoopProduct-link,
        .woocommerce-page ul.products li.product .woocommerce-LoopProduct-link {
            display: flex !important;
            flex-direction: column !important;
            flex-grow: 1 !important;
            justify-content: flex-start !important;
            text-decoration: none !important;
            color: inherit !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Buttons styling on grid cards */
        ul.products li.product .button,
        ul.products li.product a.button,
        .products li.product .button,
        .products li.product a.button,
        .woocommerce ul.products li.product .button,
        .woocommerce ul.products li.product a.button,
        .woocommerce-page ul.products li.product .button,
        .woocommerce-page ul.products li.product a.button,
        .woocommerce ul.products li.product .add_to_cart_button,
        .woocommerce-page ul.products li.product .add_to_cart_button,
        ul.products li.product .add_to_cart_button,
        .products li.product .add_to_cart_button {
            margin-top: auto !important; /* Force button to sit nicely at the bottom */
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            padding: 13px 20px !important;
            font-size: 13px !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            background-color: #09385B !important;
            background: #09385B !important;
            color: #ffffff !important;
            border-radius: 10px !important;
            border: none !important;
            cursor: pointer !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            gap: 6px !important;
            text-decoration: none !important;
            transition: all 0.2s cubic-bezier(0.16,1,0.3,1) !important;
            box-shadow: 0 4px 12px rgba(9, 56, 91, 0.18) !important;
            line-height: 1.2 !important;
            height: auto !important;
            float: none !important;
            text-transform: none !important;
        }

        ul.products li.product .button:hover,
        ul.products li.product a.button:hover,
        .products li.product .button:hover,
        .products li.product a.button:hover,
        .woocommerce ul.products li.product .button:hover,
        .woocommerce ul.products li.product a.button:hover,
        .woocommerce-page ul.products li.product .button:hover,
        .woocommerce-page ul.products li.product a.button:hover,
        .woocommerce ul.products li.product .add_to_cart_button:hover,
        .woocommerce-page ul.products li.product .add_to_cart_button:hover,
        ul.products li.product .add_to_cart_button:hover,
        .products li.product .add_to_cart_button:hover {
            background-color: #021B31 !important;
            background: #021B31 !important;
            color: #FFFDD0 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 18px rgba(2, 27, 49, 0.25) !important;
        }

        ul.products li.product .added_to_cart,
        .products li.product .added_to_cart,
        .woocommerce ul.products li.product .added_to_cart,
        .woocommerce-page ul.products li.product .added_to_cart {
            display: block !important;
            margin-top: 10px !important;
            font-size: 13px !important;
            color: #29a36a !important;
            font-weight: 600 !important;
            text-align: center !important;
            text-decoration: none !important;
        }

        /* Beautiful Empty Cart Overrides */
        .woocommerce-cart .woocommerce .cart-empty,
        .woocommerce-cart .cart-empty,
        .woocommerce .cart-empty {
            text-align: center !important;
            font-size: 20px !important;
            color: #021B31 !important;
            font-weight: 600 !important;
            margin: 30px auto 20px auto !important;
            padding: 0 16px !important;
            border: none !important;
            background: none !important;
            box-shadow: none !important;
            font-family: 'Poppins', sans-serif !important;
            display: block !important;
            width: 100% !important;
            float: none !important;
            line-height: 1.4 !important;
        }

        /* Target the parent container or direct siblings around the crying face */
        .woocommerce-cart .woocommerce p.cart-empty + .return-to-shop,
        .woocommerce-cart .cart-empty + .return-to-shop,
        .woocommerce .return-to-shop {
            text-align: center !important;
            margin: 20px 0 50px 0 !important;
            float: none !important;
            display: block !important;
            width: 100% !important;
        }

        .woocommerce-cart .woocommerce .return-to-shop a.button.wc-backward,
        .woocommerce .return-to-shop a.button.wc-backward {
            background-color: #021B31 !important;
            background: #021B31 !important;
            color: #FFFDD0 !important;
            padding: 14px 30px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            font-family: 'Poppins', sans-serif !important;
            border-radius: 12px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            text-transform: none !important;
            width: auto !important;
            box-shadow: 0 4px 12px rgba(2, 27, 49, 0.15) !important;
            transition: all 0.2s ease !important;
            text-decoration: none !important;
            height: auto !important;
            line-height: 1.2 !important;
        }

        .woocommerce-cart .woocommerce .return-to-shop a.button.wc-backward:hover,
        .woocommerce .return-to-shop a.button.wc-backward:hover {
            background-color: #09385B !important;
            background: #09385B !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(9, 56, 91, 0.3) !important;
            color: #ffffff !important;
        }

        /* Global WooCommerce Typography */
        .woocommerce, .woocommerce-page, .subito-custom-outer-card {
            color: #021B31 !important;
            font-family: 'Inter', sans-serif !important;
        }

        .woocommerce h1, .woocommerce h2, .woocommerce h3, .woocommerce h4,
        .subito-custom-outer-card h1, .subito-custom-outer-card h2, .subito-custom-outer-card h3 {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            color: #021B31 !important;
        }

        .subito-custom-outer-card h2 {
            font-size: 22px !important;
            font-weight: 700 !important;
            color: #021B31 !important;
            text-align: center !important;
            display: block !important;
            margin: 40px auto 24px auto !important;
            border-bottom: none !important;
            padding-bottom: 0 !important;
            position: relative !important;
        }

        .subito-custom-outer-card h2::after {
            content: "" !important;
            display: block !important;
            width: 50px !important;
            height: 3px !important;
            background-color: #88c057 !important;
            margin: 10px auto 0 auto !important;
            border-radius: 2px !important;
        }

        /* Notification Banners / Alert Overrides */
        .woocommerce-message, .woocommerce-error, .woocommerce-info {
            background-color: #FAF8EB !important;
            border-radius: 12px !important;
            padding: 16px 24px !important;
            border: 1px solid #021B31 !important;
            border-left-width: 6px !important;
            box-shadow: 0 4px 12px rgba(2, 27, 49, 0.03) !important;
            font-weight: 500 !important;
            font-size: 14.5px !important;
            color: #021B31 !important;
            margin-bottom: 28px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            list-style: none !important;
        }

        .woocommerce-message {
            border-left-color: #29a36a !important; /* Green */
            background-color: #f1fcf7 !important;
            border-color: #b7eccf !important;
            color: #106032 !important;
        }

        .woocommerce-error {
            border-left-color: #e0495b !important; /* Red */
            background-color: #fff5f6 !important;
            border-color: #fbd2d6 !important;
            color: #a12b37 !important;
        }

        .woocommerce-info {
            border-left-color: #185a9d !important; /* Blue */
            background-color: #f2f7fc !important;
            border-color: #d1e3f5 !important;
            color: #113f6e !important;
        }

        .woocommerce-message .button, .woocommerce-info .button, .woocommerce-error .button {
            background-color: #021B31 !important;
            color: #ffffff !important;
            padding: 8px 18px !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            border: none !important;
            box-shadow: none !important;
            text-decoration: none !important;
            float: none !important;
            margin-left: auto !important;
        }

        .woocommerce-message .button:hover, .woocommerce-info .button:hover {
            background-color: #09385b !important;
        }

        /* Buttons Styling (Primary) */
        .woocommerce #respond input#submit, 
        .woocommerce a.button, 
        .woocommerce button.button, 
        .woocommerce input.button,
        .woocommerce #respond input#submit.alt, 
        .woocommerce a.button.alt, 
        .woocommerce button.button.alt, 
        .woocommerce input.button.alt,
        .woocommerce-cart .wc-proceed-to-checkout a.checkout-button,
        .woocommerce-button,
        #place_order,
        .woocommerce-checkout #place_order {
            width: 100% !important;
            padding: 16px 28px !important;
            background-color: #09385B !important;
            background: #09385B !important;
            color: #ffffff !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14.5px !important;
            border: none !important;
            border-radius: 12px !important;
            cursor: pointer !important;
            transition: all 0.3s cubic-bezier(0.16,1,0.3,1) !important;
            box-shadow: 0 10px 24px -8px rgba(9,56,91,0.4) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            text-decoration: none !important;
            outline: none !important;
            line-height: 1 !important;
            height: auto !important;
            text-transform: none !important;
        }

        .woocommerce #respond input#submit:hover, 
        .woocommerce a.button:hover, 
        .woocommerce button.button:hover, 
        .woocommerce input.button:hover,
        .woocommerce #respond input#submit.alt:hover, 
        .woocommerce a.button.alt:hover, 
        .woocommerce button.button.alt:hover, 
        .woocommerce input.button.alt:hover,
        .woocommerce-cart .wc-proceed-to-checkout a.checkout-button:hover,
        #place_order:hover,
        .woocommerce-checkout #place_order:hover {
            background-color: #0a4571 !important;
            background: #0a4571 !important;
            color: #ffffff !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 16px 30px -10px rgba(9,56,91,0.55) !important;
        }

        /* Secondary actions button overrides (e.g. coupon buttons, update cart) */
        .woocommerce-page .actions .button,
        .woocommerce-page #coupon_code + .button,
        .woocommerce input.button:disabled, 
        .woocommerce button.button:disabled,
        .woocommerce input.button:disabled[disabled], 
        .woocommerce button.button:disabled[disabled] {
            width: auto !important;
            background-color: transparent !important;
            background: transparent !important;
            color: #021B31 !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            border: 1.5px solid var(--subito-border) !important;
            border-radius: 10px !important;
            padding: 12px 20px !important;
            box-shadow: none !important;
            height: auto !important;
            opacity: 1 !important;
            cursor: pointer !important;
        }

        .woocommerce-page .actions .button:hover,
        .woocommerce-page #coupon_code + .button:hover {
            background-color: rgba(2,27,49,0.03) !important;
            border-color: #09385B !important;
            color: #021B31 !important;
            transform: none !important;
        }

        /* Tables & Cart Content Look and Feel */
        .woocommerce table.shop_table {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            border: 1px solid #eef1f4 !important;
            border-radius: 12px !important;
            overflow: hidden !important;
            margin-bottom: 30px !important;
            background-color: #FAF8EB !important;
        }

        .woocommerce table.shop_table th {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            background-color: #FAF8EB !important;
            color: #021B31 !important;
            border-bottom: 2px solid #021B31 !important;
            padding: 16px 20px !important;
            font-size: 13px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
        }

        .woocommerce table.shop_table td {
            padding: 18px 20px !important;
            border-top: 1px solid #eef1f4 !important;
            border-bottom: none !important;
            background-color: #ffffff !important;
            color: #5b6b78 !important;
            font-size: 14px !important;
            vertical-align: middle !important;
        }

        .woocommerce table.shop_table tr:last-child td {
            border-bottom: none !important;
        }

        /* Coupon / Actions Row on Cart */
        .woocommerce-page table.shop_table td.actions {
            background-color: #FAF8EB !important;
            padding: 20px !important;
        }

        .woocommerce-page .coupon {
            display: inline-flex !important;
            align-items: center !important;
            gap: 10px !important;
            flex-wrap: wrap !important;
        }

        /* Input / Fields customization */
        .woocommerce-page .coupon input#coupon_code {
            width: 151px !important;
            min-height: 44px !important;
            border-radius: 10px !important;
            border: 1.5px solid #e4e9ee !important;
            padding: 8px 14px !important;
            font-size: 13px !important;
            background: #ffffff !important;
            font-family: 'Inter', sans-serif !important;
            box-shadow: none !important;
        }

        /* Cart Thumbnail Rounded */
        .woocommerce-cart table.shop_table tr td.product-thumbnail img {
            width: 54px !important;
            height: 54px !important;
            border-radius: 8px !important;
            border: 1px solid #eef1f4 !important;
            object-fit: cover !important;
        }

        .woocommerce-cart table.shop_table tr td.product-name a {
            color: #021B31 !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            text-decoration: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        .woocommerce-cart table.shop_table tr td.product-name a:hover {
            color: #09385B !important;
            text-decoration: underline !important;
        }

        /* Cart Totals panel style */
        .cart-collaterals {
            display: grid !important;
            grid-template-columns: 1fr !important;
            gap: 24px !important;
            margin-top: 40px !important;
        }

        @media (min-width: 1024px) {
            .cart-collaterals {
                grid-template-columns: 1.2fr 1fr !important;
            }
            .cart-collaterals .cross-sells {
                display: block !important;
            }
        }

        .cart-collaterals .cart_totals {
            width: 100% !important;
            background-color: #FAF8EB !important;
            border-radius: 16px !important;
            padding: 30px !important;
            border: 1.5px solid #eef1f4 !important;
            float: none !important;
        }

        .cart-collaterals .cart_totals h2 {
            font-size: 18px !important;
            border-bottom: 2px solid #021B31 !important;
            padding-bottom: 8px !important;
            margin-bottom: 18px !important;
        }

        .cart-collaterals .cart_totals table {
            width: 100% !important;
            margin-bottom: 20px !important;
            border: none !important;
        }

        .cart-collaterals .cart_totals table tr td, 
        .cart-collaterals .cart_totals table tr th {
            background-color: transparent !important;
            border: none !important;
            border-bottom: 1px solid rgba(2, 27, 49, 0.08) !important;
            padding: 12px 0 !important;
            font-size: 14px !important;
            text-align: left !important;
        }

        .cart-collaterals .cart_totals table tr th {
            font-weight: 600 !important;
            font-family: 'Poppins', sans-serif !important;
            color: #021B31 !important;
            width: 35% !important;
        }

        .cart-collaterals .cart_totals table tr.order-total th,
        .cart-collaterals .cart_totals table tr.order-total td {
            border-bottom: none !important;
            padding-top: 18px !important;
        }

        .cart-collaterals .cart_totals table tr.order-total td strong {
            font-size: 20px !important;
            color: #021B31 !important;
            font-family: 'Poppins', sans-serif !important;
        }

        /* Checkout Form Styling & Fields */
        .woocommerce form .form-row {
            margin-bottom: 20px !important;
            display: flex !important;
            flex-direction: column !important;
        }

        .woocommerce form .form-row label {
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #021B31 !important;
            margin-bottom: 8px !important;
            font-family: 'Poppins', sans-serif !important;
        }

        .woocommerce form .form-row input.input-text, 
        .woocommerce form .form-row textarea {
            width: 100% !important;
            background: #ffffff !important;
            border: 1.5px solid #e4e9ee !important;
            border-radius: 12px !important;
            padding: 14px 18px !important;
            font-size: 14px !important;
            color: #021B31 !important;
            transition: all 0.25s ease !important;
            box-shadow: none !important;
            outline: none !important;
            box-sizing: border-box !important;
        }

        .woocommerce form .form-row input.input-text:focus, 
        .woocommerce form .form-row textarea:focus {
            border-color: #021B31 !important;
            box-shadow: 0 0 0 4px rgba(2, 27, 49, 0.06) !important;
        }

        .woocommerce form .form-row textarea {
            height: 120px !important;
            resize: vertical !important;
        }

        /* Select2 Dropdown overrides */
        .select2-container--default .select2-selection--single {
            background-color: #ffffff !important;
            border: 1.5px solid #e4e9ee !important;
            border-radius: 12px !important;
            height: 52px !important;
            padding: 12px 14px !important;
            outline: none !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: inherit !important;
            color: #021B31 !important;
            padding: 0 !important;
            font-size: 14px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
            right: 14px !important;
        }

        /* Checkout layout columns */
        @media (min-width: 1024px) {
            .woocommerce-checkout form.checkout {
                display: grid !important;
                grid-template-columns: 1.2fr 1fr !important;
                gap: 40px !important;
                align-items: start !important;
            }
            #customer_details {
                grid-column: 1 !important;
                grid-row: 1 / span 3 !important;
                display: block !important;
                width: 100% !important;
                float: none !important;
                margin: 0 !important;
            }
            .woocommerce-checkout #customer_details .col-1,
            .woocommerce-checkout #customer_details .col-2 {
                width: 100% !important;
                float: none !important;
                margin: 0 0 24px 0 !important;
                padding: 0 !important;
            }
            #order_review_heading {
                grid-column: 2 !important;
                grid-row: 1 !important;
                margin-top: 0 !important;
            }
            #order_review {
                grid-column: 2 !important;
                grid-row: 2 !important;
                width: 100% !important;
                float: none !important;
                margin: 0 !important;
            }
        }
        @media (max-width: 1023px) {
            #customer_details {
                display: block !important;
                width: 100% !important;
            }
            .woocommerce-checkout #customer_details .col-1,
            .woocommerce-checkout #customer_details .col-2 {
                width: 100% !important;
                float: none !important;
                margin: 0 0 24px 0 !important;
            }
        }

        /* Order Review Panel style (Checkout Page) */
        #order_review_heading {
            margin-top: 40px !important;
            font-size: 20px !important;
            border-bottom: 2px solid #021B31 !important;
            padding-bottom: 8px !important;
            margin-bottom: 20px !important;
        }

        #order_review {
            background-color: #FAF8EB !important;
            border-radius: 16px !important;
            padding: 30px !important;
            border: 1.5px solid #eef1f4 !important;
            box-sizing: border-box !important;
        }

        #order_review table.shop_table {
            background-color: #ffffff !important;
            border: 1px solid #eef1f4 !important;
        }

        #order_review table.shop_table th, 
        #order_review table.shop_table td {
            background-color: #ffffff !important;
        }

        /* Payment Methods on Checkout page */
        #payment {
            background: transparent !important;
            border: none !important;
            margin-top: 20px !important;
            padding: 0 !important;
        }

        #payment ul.payment_methods {
            list-style: none !important;
            padding: 0 !important;
            margin: 0 0 24px 0 !important;
            border-bottom: 1px solid rgba(2, 27, 49, 0.08) !important;
        }

        #payment ul.payment_methods > li {
            padding: 16px 20px !important;
            background: #ffffff !important;
            border: 1.5px solid #eef1f4 !important;
            border-radius: 12px !important;
            margin-bottom: 12px !important;
            list-style-type: none !important;
            cursor: pointer !important;
        }

        #payment ul.payment_methods > li.woocommerce-notice {
            background: none !important;
            border: none !important;
        }

        #payment ul.payment_methods > li input[type="radio"] {
            margin: 0 10px 0 0 !important;
            accent-color: #021B31 !important;
            position: relative !important;
            display: inline-block !important;
            vertical-align: middle !important;
            float: none !important;
            background: none !important;
            border: none !important;
        }

        #payment ul.payment_methods > li label {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 14px !important;
            color: #021B31 !important;
            cursor: pointer !important;
            display: inline-block !important;
            vertical-align: middle !important;
            float: none !important;
            margin: 0 !important;
        }

        #payment div.payment_box {
            background-color: #FAF8EB !important;
            color: #5b6b78 !important;
            border-radius: 8px !important;
            padding: 14px 18px !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            margin: 12px 0 0 0 !important;
            border: 1px solid rgba(2, 27, 49, 0.05) !important;
        }

        /* Elegant WooCommerce Checkout BlockerOverlay / Spinner styles */
        .blockUI.blockOverlay {
            background-color: #021B31 !important;
            opacity: 0.35 !important;
            backdrop-filter: blur(2px) !important;
            border-radius: 16px !important;
        }
        .blockUI.blockMsg {
            border: none !important;
            background: transparent !important;
            color: #ffffff !important;
        }
        .blockUI .blockMsg::before {
            content: "" !important;
            display: block !important;
            width: 32px !important;
            height: 32px !important;
            border: 3px solid rgba(255, 255, 255, 0.3) !important;
            border-radius: 50% !important;
            border-top-color: #ffffff !important;
            animation: subito-spin 0.8s linear infinite !important;
            margin: 0 auto !important;
        }
        @keyframes subito-spin {
            to { transform: rotate(360deg); }
        }

        #payment div.payment_box::before {
            display: none !important; /* Hide ugly arrow */
        }

        /* Quantity Field Override */
        .woocommerce .quantity .qty {
            width: 72px !important;
            height: 44px !important;
            border-radius: 8px !important;
            border: 1.5px solid #e4e9ee !important;
            text-align: center !important;
            font-weight: 600 !important;
            color: #021B31 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }

        .woocommerce .quantity .qty:focus {
            border-color: #021B31 !important;
            outline: none !important;
        }

        /* Thank you / Order Received details styles */
        .woocommerce-order-received .woocommerce-thankyou-order-received {
            background-color: #eafdf4 !important;
            border: 1.5px solid #29a36a !important;
            border-radius: 12px !important;
            padding: 24px !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            font-size: 18px !important;
            color: #106032 !important;
            text-align: center !important;
            margin-bottom: 30px !important;
        }

        ul.woocommerce-order-overview {
            list-style: none !important;
            background-color: #FAF8EB !important;
            border: 1px solid #eef1f4 !important;
            border-radius: 12px !important;
            padding: 24px !important;
            margin: 0 0 30px 0 !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 20px !important;
            justify-content: space-between !important;
        }

        ul.woocommerce-order-overview li {
            border: none !important;
            padding: 0 !important;
            margin: 0 !important;
            font-size: 12px !important;
            color: #5b6b78 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            font-weight: 600 !important;
            list-style-type: none !important;
        }

        ul.woocommerce-order-overview li strong {
            display: block !important;
            font-size: 16px !important;
            color: #021B31 !important;
            margin-top: 4px !important;
            text-transform: none !important;
            font-family: 'Poppins', sans-serif !important;
        }

        .woocommerce-order .order_details {
            margin-bottom: 30px !important;
        }

        .woocommerce-order .customer_details {
            background-color: #FAF8EB !important;
            border-radius: 16px !important;
            padding: 30px !important;
            border: 1.5px solid #eef1f4 !important;
            margin-bottom: 30px !important;
            box-sizing: border-box !important;
        }

        .woocommerce-order .customer_details h2 {
            font-size: 18px !important;
            margin-bottom: 16px !important;
            border-bottom: 1.5px solid rgba(2, 27, 49, 0.08) !important;
            padding-bottom: 8px !important;
        }

        .woocommerce-order .customer_details address {
            font-style: normal !important;
            line-height: 1.6 !important;
            font-size: 14px !important;
            color: #5b6b78 !important;
        }

        /* Remove Cart link */
        .woocommerce a.remove {
            color: #e0495b !important;
            font-size: 22px !important;
            line-height: 1 !important;
            height: 28px !important;
            width: 28px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border-radius: 50% !important;
            background-color: #fff5f6 !important;
            font-weight: normal !important;
        }

        .woocommerce a.remove:hover {
            color: #ffffff !important;
            background-color: #e0495b !important;
        }

        /* Unified Checkout page section headings and borders */
        .woocommerce-checkout h3, 
        .woocommerce-checkout h2,
        #order_review_heading {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            font-size: 18px !important;
            color: #021B31 !important;
            border-bottom: 2px solid #021B31 !important;
            padding-bottom: 8px !important;
            margin-bottom: 20px !important;
            margin-top: 24px !important;
            text-transform: none !important;
            letter-spacing: normal !important;
            clear: both !important;
        }

        /* Ensure related products display matches main shop loop grid layout exactly */
        .woocommerce .related.products,
        .woocommerce-page .related.products,
        .woocommerce .upsells.products,
        .woocommerce-page .upsells.products {
            width: 100% !important;
            clear: both !important;
            float: none !important;
            margin-top: 50px !important;
            border-top: 1px solid #eef1f4 !important;
            padding-top: 40px !important;
            box-sizing: border-box !important;
        }

        /* Adjust related products title style */
        .woocommerce .related.products h2,
        .woocommerce-page .related.products h2 {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 700 !important;
            font-size: 20px !important;
            color: #021B31 !important;
            margin-bottom: 24px !important;
            border-bottom: none !important;
            text-align: left !important;
        }

        /* --- MODERN HIGH-END CHECKOUT & ACCESSIBILITY OVERRIDES --- */
        
        /* Force checkout containers to look pristine with appropriate margins and padding */
        .woocommerce-checkout form.checkout {
            margin-top: 20px !important;
        }

        /* Prevent radio buttons and checkbox circles from overlapping with text labels */
        .woocommerce-checkout input[type="radio"], 
        .woocommerce-checkout input[type="checkbox"],
        #payment ul.payment_methods > li input[type="radio"], 
        #payment ul.payment_methods > li input[type="checkbox"],
        #payment input[type="checkbox"],
        #payment input[type="radio"],
        .woocommerce-checkout .form-row-checkbox input[type="checkbox"],
        .woocommerce-form__label-for-checkbox input[type="checkbox"],
        #payment .woocommerce-SavedPaymentMethods-save input[type="checkbox"],
        .woocommerce-terms-and-conditions-wrapper input[type="checkbox"] {
            display: inline-block !important;
            float: none !important;
            vertical-align: middle !important;
            margin: 0 10px 0 0 !important;
            width: 18px !important;
            height: 18px !important;
            min-width: 18px !important;
            max-width: 18px !important;
            position: relative !important;
            top: -1.5px !important;
            outline: none !important;
            cursor: pointer !important;
            accent-color: #09385B !important;
            -webkit-appearance: auto !important;
            appearance: auto !important;
            box-shadow: none !important;
            flex-shrink: 0 !important;
        }

        /* Force labels to behave as clean inline blocks sitting comfortably alongside inputs */
        .woocommerce-checkout label, 
        .woocommerce-checkout .form-row label,
        #payment ul.payment_methods > li label,
        .woocommerce-checkout .form-row-checkbox label,
        .woocommerce-form__label-for-checkbox {
            display: inline-flex !important;
            align-items: center !important;
            float: none !important;
            vertical-align: middle !important;
            margin: 0 !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 600 !important;
            color: #021B31 !important;
            cursor: pointer !important;
            font-size: 14.5px !important;
            line-height: 1.4 !important;
        }

        /* Clean up secondary/terms checkboxes alignment and prevent wrapping */
        .woocommerce-checkout .form-row-checkbox,
        .woocommerce-checkout .woocommerce-form__label-for-checkbox,
        label.checkbox,
        .woocommerce-form__label-for-checkbox,
        .woocommerce-SavedPaymentMethods-save,
        .woocommerce-SavedPaymentMethods-save label,
        #payment .woocommerce-SavedPaymentMethods-save,
        #payment .woocommerce-SavedPaymentMethods-save label,
        .woocommerce-terms-and-conditions-wrapper label,
        .woocommerce-privacy-policy-text label,
        .woocommerce-checkout-payment p.form-row.validate-required label {
            display: flex !important;
            flex-direction: row !important;
            align-items: flex-start !important; /* aligned to top line */
            justify-content: flex-start !important;
            flex-wrap: nowrap !important;
            gap: 12px !important;
            width: 100% !important;
            margin: 14px 0 !important;
            cursor: pointer !important;
            padding: 4px 0 !important;
            box-sizing: border-box !important;
        }

        .woocommerce-checkout .form-row-checkbox span,
        .woocommerce-checkout .woocommerce-form__label-for-checkbox span,
        label.checkbox span,
        .woocommerce-terms-and-conditions-checkbox-text,
        .woocommerce-SavedPaymentMethods-save label span,
        #payment .woocommerce-SavedPaymentMethods-save span {
            font-family: 'Poppins', sans-serif !important;
            font-weight: 500 !important;
            font-size: 13.5px !important;
            color: #021B31 !important;
            line-height: 1.4 !important;
            display: inline-block !important;
            vertical-align: middle !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Elevating the list items containing payment options (direct-child only to avoid bloating child elements inside payment_box!) */
        #payment ul.payment_methods > li {
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 12px !important;
            padding: 16px 20px !important;
            background: #ffffff !important;
            border: 1.5px solid #eef1f4 !important;
            border-radius: 12px !important;
            margin-bottom: 12px !important;
            list-style-type: none !important;
            transition: all 0.2s cubic-bezier(0.16,1,0.3,1) !important;
            box-sizing: border-box !important;
            position: relative !important;
        }

        #payment ul.payment_methods > li:hover {
            border-color: #09385B !important;
            background-color: #fcfdfe !important;
        }

        #payment div.payment_box {
            width: 100% !important;
            background-color: #FAF8EB !important;
            color: #021B31 !important;
            border-radius: 8px !important;
            padding: 14px 18px !important;
            font-size: 13px !important;
            line-height: 1.55 !important;
            margin: 12px 0 0 0 !important;
            border: 1px solid rgba(2, 27, 49, 0.05) !important;
            box-sizing: border-box !important;
            font-family: 'Poppins', sans-serif !important;
            font-weight: 400 !important;
        }

        /* Clean style for saved payment methods inside Stripe box */
        #payment ul.wc-saved-payment-methods,
        #payment ul.woocommerce-SavedPaymentMethods {
            list-style: none !important;
            margin: 12px 0 !important;
            padding: 0 !important;
            display: block !important;
        }
        #payment ul.wc-saved-payment-methods li,
        #payment ul.woocommerce-SavedPaymentMethods li {
            display: flex !important;
            align-items: center !important;
            padding: 12px 16px !important;
            background: #ffffff !important;
            border: 1.5px solid #e4e9ee !important;
            border-radius: 8px !important;
            margin-bottom: 10px !important;
            gap: 12px !important;
            cursor: pointer !important;
            width: 100% !important;
            box-sizing: border-box !important;
            float: none !important;
            list-style-type: none !important;
        }
        #payment ul.wc-saved-payment-methods li:hover,
        #payment ul.woocommerce-SavedPaymentMethods li:hover {
            border-color: #021B31 !important;
            background-color: #fcfdfe !important;
        }
        #payment ul.wc-saved-payment-methods li input[type="radio"],
        #payment ul.woocommerce-SavedPaymentMethods li input[type="radio"] {
            margin: 0 !important;
            width: 18px !important;
            height: 18px !important;
            min-width: 18px !important;
            max-width: 18px !important;
            flex-shrink: 0 !important;
            display: inline-block !important;
            vertical-align: middle !important;
            position: relative !important;
            appearance: auto !important;
            -webkit-appearance: auto !important;
        }
        #payment ul.wc-saved-payment-methods li label,
        #payment ul.woocommerce-SavedPaymentMethods li label {
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: #021B31 !important;
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            vertical-align: middle !important;
            cursor: pointer !important;
        }

        /* Force Stripe credit card nested fields to align and not overlap */
        .wc-stripe-card-elements-container {
            margin-top: 10px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Fix the Terms and conditions layout and privacy policy structure */
        .woocommerce-checkout-payment .woocommerce-privacy-policy-text {
            border-top: 1px solid #eef1f4 !important;
            padding-top: 18px !important;
            margin-top: 18px !important;
            margin-bottom: 14px !important;
        }
        .woocommerce-checkout .woocommerce-terms-and-conditions-wrapper {
            border-top: none !important;
            padding-top: 0 !important;
            margin-top: 0 !important;
            margin-bottom: 14px !important;
        }
        .woocommerce-terms-and-conditions,
        div.woocommerce-terms-and-conditions {
            max-height: 100px !important;
            overflow-y: auto !important;
            padding: 10px !important;
            background: #fcfdfe !important;
            border: 1px solid #eef1f4 !important;
            border-radius: 8px !important;
            margin-bottom: 15px !important;
            font-size: 12px !important;
            color: #5b6b78 !important;
        }

        /* Hide broken / empty box icon bullet next to alerts */
        .woocommerce-message::before, 
        .woocommerce-error::before, 
        .woocommerce-info::before,
        .woocommerce-message::after,
        .woocommerce-error::after,
        .woocommerce-info::after {
            content: none !important;
            display: none !important;
        }

        /* Clean up checkout layout margins on mobile */
        @media (max-width: 767px) {
            .woocommerce form .form-row {
                width: 100% !important;
                margin-right: 0 !important;
            }
        }
    </style>
</head>
<body <?php body_class( 'page-template-subito-student-dashboard-template woocommerce-page' ); ?>>

<!-- CUSTOM SUBITO EDUCATION HEADER -->
<header class="subito-custom-header">
    <div class="subito-custom-header-container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="subito-custom-logo-link">
            <img src="https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png" alt="Subito Education" class="subito-custom-logo-img">
        </a>

        <div class="subito-custom-header-nav">
            <!-- Socials & Desktop Utility Links -->
            <div class="subito-custom-header-icons subito-custom-header-icons-desktop">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="TikTok">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .8.11V9.4a6.83 6.83 0 0 0-1-.07A6.33 6.33 0 0 0 5 15.67a6.33 6.33 0 0 0 11.4 3.73v-9.3a8.21 8.21 0 0 0 4.8 1.6V8.26a4.83 4.83 0 0 1-1.61-1.57z"/></svg>
                </a>
            </div>

            <!-- Dynamic Portal CTA Button -->
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( wp_logout_url( site_url( '/student-portal/' ) ) ); ?>" class="subito-custom-cta-button">Log Out</a>
            <?php else : ?>
                <a href="<?php echo esc_url( site_url( '/student-portal/' ) ); ?>" class="subito-custom-cta-button">Login</a>
            <?php endif; ?>

            <!-- Hamburger Button -->
            <button class="subito-custom-menu-toggle" id="subitoCustomMenuToggle" aria-label="Toggle Menu">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <div class="subito-custom-mobile-menu" id="subitoCustomMobileMenu">
        <div class="subito-custom-mobile-menu-socials" style="margin-top: 0 !important; border-top: none !important; padding-top: 0 !important; justify-content: center !important;">
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Facebook">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="LinkedIn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
            </a>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
            </a>
            <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="TikTok">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="subito-custom-icon" style="border:none;"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .8.11V9.4a6.83 6.83 0 0 0-1-.07A6.33 6.33 0 0 0 5 15.67a6.33 6.33 0 0 0 11.4 3.73v-9.3a8.21 8.21 0 0 0 4.8 1.6V8.26a4.83 4.83 0 0 1-1.61-1.57z"/></svg>
            </a>
        </div>
    </div>
</header>

<!-- APPLICATION WRAPPER & PRIMARY VIEWPORT -->
<div id="subito-dashboard-app-root" class="subito-portal-isolation-shell" style="width: 100% !important; max-width: 100% !important; min-height: auto !important; background: #021B31 !important; margin: 0 !important; padding: 40px 16px !important; box-sizing: border-box !important; position: relative !important;">
    <div class="subito-portal-app-inner" style="max-width: 1200px !important; margin: 0 auto !important; width: 100% !important; box-sizing: border-box !important;">
        
        <div class="subito-portal-container" style="background:#021B31 !important; display:block; padding: 0 !important; margin: 0 !important; min-height: auto !important; border: none !important;">
            
            <div class="subito-custom-outer-card">
                
                <!-- Page Title -->
                <div style="border-bottom: 2px solid #eef1f4; padding-bottom: 20px; margin-bottom: 30px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 28px;">🛒</span>
                        <h1 style="font-family:'Poppins', sans-serif !important; font-weight:700 !important; font-size:26px !important; color:#021B31 !important; margin:0; line-height:1.2;">
                            <?php 
                            if ( function_exists( 'is_shop' ) && is_shop() ) {
                                echo 'Shop';
                            } elseif ( function_exists( 'is_cart' ) && is_cart() ) {
                                echo 'Cart';
                            } elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
                                echo 'Checkout';
                            } elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
                                echo 'My Account';
                            } elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
                                single_term_title();
                            } elseif ( function_exists( 'is_product' ) && is_product() ) {
                                the_title();
                            } else {
                                the_title();
                            }
                            ?>
                        </h1>
                    </div>
                    
                    <a href="<?php echo esc_url( site_url( '/student-dashboard/' ) ); ?>" style="font-family:'Poppins', sans-serif !important; font-weight: 600 !important; font-size: 13px !important; color: #021B31 !important; text-decoration: none !important; border: 1.5px solid #021B31 !important; padding: 8px 16px !important; border-radius: 8px !important; background: #FFFDD0 !important; display: inline-flex !important; align-items: center; gap: 6px;">
                        <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>Back to Dashboard</span>
                    </a>
                </div>

                <?php
                // Standardize content rendering for WooCommerce pages vs products vs archives
                if ( function_exists( 'is_product' ) && ( is_product() || is_shop() || is_product_category() || is_product_tag() || is_singular( 'product' ) ) ) {
                    woocommerce_content();
                } else {
                    if ( have_posts() ) :
                        while ( have_posts() ) :
                            the_post();
                            the_content();
                        endwhile;
                    endif;
                }
                ?>
            </div>
        </div>

    </div>
</div>

<!-- BEAUTIFUL CUSTOM DARK NAVY FOOTER -->
<footer class="subito-custom-footer">
    <div class="subito-custom-footer-grid">
        <!-- Logo/Intro Column -->
        <div class="subito-custom-footer-col">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="text-decoration:none;">
                <img src="https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png" alt="Subito Education" class="subito-custom-footer-logo">
            </a>
            <p class="subito-custom-footer-text">
                Providing standard and luxury training modules for contemporary piano learning, virtual custom coaching, and private study lessons.
            </p>
        </div>

        <!-- Contact Column -->
        <div class="subito-custom-footer-col">
            <h4 class="subito-custom-footer-title">Contact</h4>
            <div class="subito-custom-footer-socials">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="Facebook">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="TikTok">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:18px;height:18px;"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .8.11V9.4a6.83 6.83 0 0 0-1-.07A6.33 6.33 0 0 0 5 15.67a6.33 6.33 0 0 0 11.4 3.73v-9.3a8.21 8.21 0 0 0 4.8 1.6V8.26a4.83 4.83 0 0 1-1.61-1.57z"/></svg>
                </a>
            </div>
            <div class="subito-custom-contact-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px;color:#88c057;"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                <a href="mailto:support@subito.vip">support@subito.vip</a>
            </div>
        </div>
    </div>

    <!-- Bottom Credits -->
    <div class="subito-custom-footer-bottom">
        <p class="subito-custom-footer-copy">Copyright &copy; 2026 Subito Education.</p>
        <div class="subito-custom-footer-legal">
            <a href="#">Privacy Policy</a>
            <span style="color: rgba(255, 255, 255, 0.15)">|</span>
            <a href="#">Terms</a>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggleBtn = document.getElementById('subitoCustomMenuToggle');
    var mobileMenu = document.getElementById('subitoCustomMobileMenu');
    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileMenu.classList.toggle('active');
        });
        document.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
        });
        mobileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>
