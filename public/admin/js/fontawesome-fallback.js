/**
 * Font Awesome Fallback Script for Admin Panel
 * Checks if Font Awesome loaded successfully, if not, loads from alternative CDN
 * and applies Unicode fallback icons as last resort
 */

(function() {
    'use strict';

    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Check if Font Awesome is loaded by testing if an icon element exists
        setTimeout(function() {
            checkFontAwesome();
        }, 2000); // Wait 2 seconds for fonts to load
    });

    function checkFontAwesome() {
        // Create a test element with Font Awesome icon
        const testElement = document.createElement('i');
        testElement.className = 'fas fa-check';
        testElement.style.position = 'absolute';
        testElement.style.left = '-9999px';
        testElement.style.fontSize = '16px';
        document.body.appendChild(testElement);

        // Get computed style
        const computedStyle = window.getComputedStyle(testElement);
        const fontFamily = computedStyle.fontFamily || '';

        // Check if Font Awesome font is loaded
        const isFontAwesomeLoaded = fontFamily.includes('Font Awesome') || 
                                    fontFamily.includes('FontAwesome');

        // Remove test element
        document.body.removeChild(testElement);

        if (!isFontAwesomeLoaded) {
            console.warn('Font Awesome failed to load in admin panel, trying fallback...');
            loadFontAwesomeFallback();
        } else {
            // Font Awesome loaded successfully in admin panel
        }
    }

    function loadFontAwesomeFallback() {
        // First try alternative CDN
        const fallbackLink = document.createElement('link');
        fallbackLink.rel = 'stylesheet';
        fallbackLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css';
        fallbackLink.integrity = 'sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==';
        fallbackLink.crossOrigin = 'anonymous';
        fallbackLink.referrerPolicy = 'no-referrer';
        
        document.head.appendChild(fallbackLink);
        
        // Check again after fallback loads
        setTimeout(function() {
            checkFontAwesomeAgain();
        }, 3000);
    }

    function checkFontAwesomeAgain() {
        // Create another test element
        const testElement = document.createElement('i');
        testElement.className = 'fas fa-check';
        testElement.style.position = 'absolute';
        testElement.style.left = '-9999px';
        testElement.style.fontSize = '16px';
        document.body.appendChild(testElement);

        const computedStyle = window.getComputedStyle(testElement);
        const fontFamily = computedStyle.fontFamily || '';
        const isFontAwesomeLoaded = fontFamily.includes('Font Awesome') || 
                                    fontFamily.includes('FontAwesome');

        document.body.removeChild(testElement);

        if (!isFontAwesomeLoaded) {
            console.warn('Font Awesome fallback also failed in admin panel, applying basic fallback...');
            applyBasicFallback();
        } else {
            // Font Awesome fallback loaded successfully in admin panel
        }
    }

    function applyBasicFallback() {
        // Add class to body to indicate fallback is active
        document.body.classList.add('fontawesome-fallback-active');
        
        // Create basic CSS for common admin icons
        const style = document.createElement('style');
        style.textContent = `
            .fontawesome-fallback-active .fas,
            .fontawesome-fallback-active .far,
            .fontawesome-fallback-active .fab,
            .fontawesome-fallback-active .fal {
                font-family: inherit !important;
                font-style: normal !important;
                font-weight: normal !important;
            }
            
            /* Common admin icons */
            .fa-dashboard::before { content: "📊"; }
            .fa-users::before { content: "👥"; }
            .fa-cog::before { content: "⚙️"; }
            .fa-edit::before { content: "✏️"; }
            .fa-trash::before { content: "🗑️"; }
            .fa-eye::before { content: "👁️"; }
            .fa-plus::before { content: "➕"; }
            .fa-minus::before { content: "➖"; }
            .fa-save::before { content: "💾"; }
            .fa-times::before { content: "❌"; }
            .fa-check::before { content: "✅"; }
            .fa-bars::before { content: "☰"; }
            .fa-chevron-right::before { content: "›"; }
            .fa-chevron-left::before { content: "‹"; }
            .fa-chevron-up::before { content: "↑"; }
            .fa-chevron-down::before { content: "↓"; }
            .fa-sign-out-alt::before { content: "🚪"; }
            .fa-user::before { content: "👤"; }
            .fa-lock::before { content: "🔒"; }
            .fa-unlock::before { content: "🔓"; }
            .fa-bell::before { content: "🔔"; }
            .fa-envelope::before { content: "✉️"; }
            .fa-home::before { content: "🏠"; }
            .fa-chart-bar::before { content: "📈"; }
            .fa-database::before { content: "🗄️"; }
            .fa-file::before { content: "📄"; }
            .fa-folder::before { content: "📁"; }
            .fa-upload::before { content: "📤"; }
            .fa-download::before { content: "📥"; }
            .fa-print::before { content: "🖨️"; }
            .fa-search::before { content: "🔍"; }
            .fa-filter::before { content: "🔎"; }
            .fa-sort::before { content: "⇅"; }
            .fa-sort-up::before { content: "↑"; }
            .fa-sort-down::before { content: "↓"; }
            .fa-calendar::before { content: "📅"; }
            .fa-clock::before { content: "🕒"; }
            .fa-exclamation-triangle::before { content: "⚠️"; }
            .fa-info-circle::before { content: "ℹ️"; }
            .fa-question-circle::before { content: "❓"; }
            .fa-spinner::before { content: "⏳"; }
            .fa-sync::before { content: "🔄"; }
            .fa-redo::before { content: "↻"; }
            .fa-undo::before { content: "↺"; }
            
            .fontawesome-fallback-active [class^="fa-"]::before,
            .fontawesome-fallback-active [class*=" fa-"]::before {
                display: inline-block;
                margin-right: 0.3em;
                font-style: normal;
                font-weight: normal;
                line-height: 1;
                vertical-align: middle;
            }
        `;
        document.head.appendChild(style);
        
        // Basic fallback applied to admin panel
    }

    // Also check on window load
    window.addEventListener('load', function() {
        setTimeout(function() {
            checkFontAwesome();
        }, 1000);
    });

})();