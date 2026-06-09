<?php
/**
 * Template Name: Subito Student Dashboard
 * Description: Polished dynamic full-width template for Subito Student Dashboard with custom header and footer.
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
        body.page-template-subito-student-dashboard-template {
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

        /* CTA button styling */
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

        /* Custom mobile menu drawer */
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
    </style>
</head>
<body <?php body_class( 'page-template-subito-student-dashboard-template' ); ?>>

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
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                // Output page contents in case some plugins require template loop
                $content = get_the_content();
                if ( ! has_shortcode( $content, 'student_dashboard' ) ) {
                    echo do_shortcode( '[student_dashboard]' );
                } else {
                    the_content();
                }
            endwhile;
        else :
            echo do_shortcode( '[student_dashboard]' );
        endif;
        ?>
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
