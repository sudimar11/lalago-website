// App Check Helper Script
// This script defines the global waitForAppCheckToken function
// It must be loaded before jquery.validate.js with data-cfasync="false"

// App Check Helper Script Loaded

// Suppress noisy App Check throttling warnings from Firebase SDK
(function () {
    var originalWarn = console.warn;
    console.warn = function () {
        try {
            for (var i = 0; i < arguments.length; i++) {
                var arg = arguments[i];
                if (typeof arg === 'string' && (
                    arg.indexOf('AppCheck: Requests throttled') !== -1 ||
                    arg.indexOf('appCheck/throttled') !== -1 ||
                    arg.indexOf('@firebase/app-check') !== -1
                )) {
                    return; // swallow this specific SDK warning
                }
            }
        } catch (e) { }
        return originalWarn.apply(console, arguments);
    };
})();

// Global utility function to wait for App Check token with polling and timeout
// This function will be available globally before any other App Check code runs
window.waitForAppCheckToken = async function(timeoutMs = 15000) {
    // Waiting for App Check token with timeout
    
    const startTime = Date.now();
    const pollInterval = 200; // Poll every 200ms (increased from 100ms)
    
    // Check if App Check is already initialized and has a token
    if (window.appCheckInitialized && window.appCheckToken) {
        console.log('✅ App Check token already available, using cached token');
        return window.appCheckToken;
    }
    
    while (Date.now() - startTime < timeoutMs) {
        try {
            // Check if App Check is available
            if (typeof firebase === 'undefined' || typeof firebase.appCheck === 'undefined') {
                // Firebase App Check not yet available, waiting...
                await new Promise(resolve => setTimeout(resolve, pollInterval));
                continue;
            }
            
            // Try to get a fresh token (force refresh)
            const token = await firebase.appCheck().getToken(true);
            
            if (token && token.length > 0) {
                window.appCheckToken = token;
                window.appCheckInitialized = true;
                console.log('✅ App Check token obtained successfully');
                return token;
            } else {
                // App Check token is empty, retrying...
                console.log('⏳ App Check token is empty, retrying...');
            }
        } catch (error) {
            // Suppress retry logs to avoid console noise
        }
        
        await new Promise(resolve => setTimeout(resolve, pollInterval));
    }
    
    console.error('❌ App Check token timeout after', timeoutMs + 'ms');
    console.error('🔧 This may be due to:');
    console.error('   - Missing or invalid reCAPTCHA site key');
    console.error('   - Network connectivity issues');
    console.error('   - Firebase App Check not properly initialized');
    
    // Don't throw error, return null instead to allow graceful degradation
    return null;
};

// Global flag to track App Check initialization
window.appCheckInitialized = false;
window.appCheckToken = null;

// Global waitForAppCheckToken function defined and ready
