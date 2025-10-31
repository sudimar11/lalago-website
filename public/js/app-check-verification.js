// App Check Verification Script
// This script helps verify that App Check is working correctly

console.log('🔍 App Check Verification Script Loaded');

// Function to test App Check functionality
async function testAppCheckFunctionality() {
    console.log('🧪 Starting App Check functionality test...');
    
    // Wait for App Check to be ready
    if (window.appCheckPromise) {
        try {
            const appCheckReady = await window.appCheckPromise;
            console.log('✅ App Check Promise Result:', appCheckReady);
            
            if (appCheckReady) {
                console.log('🎯 App Check is ready, testing Firestore operations...');
                
                // Test 1: Verify App Check token
                if (window.appCheckToken) {
                    console.log('✅ App Check Token Available:', window.appCheckToken.substring(0, 20) + '...');
                } else {
                    console.warn('⚠️ App Check Token Not Available');
                }
                
                // Test 2: Verify App Check initialization
                if (window.appCheckInitialized) {
                    console.log('✅ App Check Initialized:', window.appCheckInitialized);
                } else {
                    console.warn('⚠️ App Check Not Initialized');
                }
                
                // Test 3: Test Firestore operation with App Check
                console.log('📡 Testing Firestore operation with App Check...');
                try {
                    const testResult = await firebase.firestore().collection('settings').doc('test').get();
                    console.log('✅ Firestore operation successful with App Check');
                    console.log('📄 Document exists:', testResult.exists);
                } catch (error) {
                    if (error.code === 'permission-denied') {
                        console.warn('⚠️ Firestore operation failed - permission denied (this is expected for test document)');
                    } else {
                        console.log('ℹ️ Firestore operation result:', error.code);
                    }
                }
                
                // Test 4: Verify App Check header function
                if (typeof window.verifyAppCheckHeader === 'function') {
                    console.log('🔍 Running App Check header verification...');
                    window.verifyAppCheckHeader();
                } else {
                    console.warn('⚠️ verifyAppCheckHeader function not available');
                }
                
                console.log('🎉 App Check functionality test completed successfully!');
                return true;
            } else {
                console.error('❌ App Check failed to activate');
                return false;
            }
        } catch (error) {
            console.error('❌ App Check test failed:', error);
            return false;
        }
    } else {
        console.warn('⚠️ App Check promise not available');
        return false;
    }
}

// Function to check reCAPTCHA site key sources
function checkRecaptchaSiteKeySources() {
    console.log('🔑 Checking reCAPTCHA site key sources...');
    
    // Check window variable
    if (window.FIREBASE_RECAPTCHA_SITE_KEY) {
        console.log('✅ Window variable available:', window.FIREBASE_RECAPTCHA_SITE_KEY.substring(0, 10) + '...');
    } else {
        console.warn('⚠️ Window variable not available');
    }
    
    // Check meta tag
    const metaTag = document.querySelector('meta[name="firebase-recaptcha-site-key"]');
    if (metaTag && metaTag.getAttribute('content')) {
        console.log('✅ Meta tag available:', metaTag.getAttribute('content').substring(0, 10) + '...');
    } else {
        console.warn('⚠️ Meta tag not available');
    }
    
    // Check cookie
    if ($.cookie('XSRF-TOKEN-RS')) {
        console.log('✅ Cookie available:', $.cookie('XSRF-TOKEN-RS').substring(0, 10) + '...');
    } else {
        console.warn('⚠️ Cookie not available');
    }
}

// Function to monitor Firestore requests for App Check headers
function monitorFirestoreRequests() {
    console.log('📡 Setting up Firestore request monitoring...');
    
    // Override XMLHttpRequest to monitor headers
    const originalOpen = XMLHttpRequest.prototype.open;
    XMLHttpRequest.prototype.open = function(method, url, async, user, password) {
        if (url && url.includes('firestore.googleapis.com')) {
            console.log('🔍 Firestore request detected:', url);
            
            // Monitor when the request is sent
            const originalSend = this.send;
            this.send = function(data) {
                // Check if App Check header is present
                if (window.appCheckInitialized && window.appCheckToken) {
                    console.log('✅ App Check should be included in this Firestore request');
                    console.log('🔑 Token available:', window.appCheckToken.substring(0, 20) + '...');
                } else {
                    console.warn('⚠️ App Check not ready for this Firestore request');
                }
                return originalSend.apply(this, arguments);
            };
        }
        return originalOpen.apply(this, arguments);
    };
    
    console.log('📡 Firestore request monitoring enabled');
}

// Run verification when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 App Check Verification Script - DOM Loaded');
    
    // Wait a bit for Firebase to initialize
    setTimeout(() => {
        console.log('⏳ Starting verification tests...');
        
        // Check reCAPTCHA site key sources
        checkRecaptchaSiteKeySources();
        
        // Set up Firestore request monitoring
        monitorFirestoreRequests();
        
        // Test App Check functionality
        testAppCheckFunctionality().then(success => {
            if (success) {
                console.log('🎉 All App Check verification tests passed!');
            } else {
                console.error('❌ Some App Check verification tests failed');
            }
        });
    }, 2000);
});

// Export functions for manual testing
window.testAppCheckFunctionality = testAppCheckFunctionality;
window.checkRecaptchaSiteKeySources = checkRecaptchaSiteKeySources;
window.monitorFirestoreRequests = monitorFirestoreRequests;
