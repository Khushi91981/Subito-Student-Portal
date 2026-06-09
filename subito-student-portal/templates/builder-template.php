<?php
/**
 * Template Name: Subito Custom Page Builder Template
 * Description: Polished page builder-compatible template with Subito's signature custom header and footer.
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
        body.page-template-subito-student-builder-template {
            margin: 0 !important;
            padding: 0 !important;
            background: #FFFDF0 !important;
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
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, color 0.15s ease !important;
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
<body <?php body_class( 'page-template-subito-student-builder-template' ); ?>>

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
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="TikTok">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path><path d="M12 8a3 3 0 0 0 3-3"></path></svg>
                </a>
            </div>

            <!-- Dynamic Portal CTA Button -->
            <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( site_url( '/student-dashboard/' ) ); ?>" class="subito-custom-cta-button">Go to Dashboard</a>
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
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
            </a>
            <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="LinkedIn">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
            </a>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
            </a>
            <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-icon-link" aria-label="TikTok">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="subito-custom-icon"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path><path d="M12 8a3 3 0 0 0 3-3"></path></svg>
            </a>
        </div>
    </div>
</header>

<!-- ISOLATED BUILDER DOCK -->
<div id="subito-builder-page-root" class="subito-portal-isolation-shell" style="width: 100% !important; max-width: 100% !important; min-height: auto !important; background: #FFFDF0 !important; margin: 0 !important; padding: 40px 16px !important; box-sizing: border-box !important; position: relative !important;">
    <div class="subito-portal-app-inner" style="max-width: 1200px !important; margin: 0 auto !important; width: 100% !important; box-sizing: border-box !important;">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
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
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                </a>
                <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="LinkedIn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="Instagram">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                </a>
                <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="subito-custom-social-icon-link" aria-label="TikTok">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px;"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path><path d="M12 8a3 3 0 0 0 3-3"></path></svg>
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
