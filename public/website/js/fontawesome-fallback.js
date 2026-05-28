/**
 * Font Awesome Fallback Script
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
            console.warn('Font Awesome failed to load, trying fallback...');
            loadFontAwesomeFallback();
        } else {
            // Font Awesome loaded successfully
        }
    }

    function loadFontAwesomeFallback() {
        // First try alternative CDN
        const fallbackLink = document.createElement('link');
        fallbackLink.rel = 'stylesheet';
        fallbackLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css';
        fallbackLink.integrity = 'sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==';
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
            console.warn('Font Awesome fallback also failed, applying Unicode fallback...');
            applyUnicodeFallback();
        } else {
            // Font Awesome fallback loaded successfully
        }
    }

    function applyUnicodeFallback() {
        // Load Unicode fallback CSS
        const unicodeFallback = document.createElement('link');
        unicodeFallback.rel = 'stylesheet';
        unicodeFallback.href = '/public/website/css/fontawesome-fallback.css';
        document.head.appendChild(unicodeFallback);
        
        // Add class to body to indicate fallback is active
        document.body.classList.add('fontawesome-fallback-active');
        
        // Unicode fallback applied
    }

    // Also check on window load
    window.addEventListener('load', function() {
        setTimeout(function() {
            checkFontAwesome();
        }, 1000);
    });

})();