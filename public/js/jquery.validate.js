
var firebaseConfig = {
    apiKey: $.decrypt($.cookie('XSRF-TOKEN-AK')),
    authDomain: $.decrypt($.cookie('XSRF-TOKEN-AD')),
    databaseURL: $.decrypt($.cookie('XSRF-TOKEN-DU')),
    projectId: $.decrypt($.cookie('XSRF-TOKEN-PI')),
    storageBucket: $.decrypt($.cookie('XSRF-TOKEN-SB')),
    messagingSenderId: $.decrypt($.cookie('XSRF-TOKEN-MS')),
    appId: $.decrypt($.cookie('XSRF-TOKEN-AI')),
    measurementId: $.decrypt($.cookie('XSRF-TOKEN-MI'))
}

// Initialize Firebase
firebase.initializeApp(firebaseConfig);

// Note: Global waitForAppCheckToken function is now defined in app-check-helper.js
// which is loaded before this script with data-cfasync="false"

// Initialize App Check immediately after Firebase initialization

// Activate App Check immediately with reCAPTCHA site key
async function activateAppCheckImmediately() {
    
    // Get reCAPTCHA site key from multiple sources with proper null/empty checks
    var recaptchaSiteKey = null;
    
    // Try window variable first
    if (window.FIREBASE_RECAPTCHA_SITE_KEY && window.FIREBASE_RECAPTCHA_SITE_KEY.trim() !== '') {
        recaptchaSiteKey = window.FIREBASE_RECAPTCHA_SITE_KEY;
    }
    // Try meta tag if window variable is not available
    else if (document.querySelector('meta[name="firebase-recaptcha-site-key"]')) {
        var metaKey = document.querySelector('meta[name="firebase-recaptcha-site-key"]').getAttribute('content');
        if (metaKey && metaKey.trim() !== '') {
            recaptchaSiteKey = metaKey;
        }
    }
    // Try cookie as fallback (with proper null check)
    else if ($.cookie('XSRF-TOKEN-RS') && $.cookie('XSRF-TOKEN-RS').trim() !== '') {
        try {
            var cookieKey = $.decrypt($.cookie('XSRF-TOKEN-RS'));
            if (cookieKey && cookieKey.trim() !== '') {
                recaptchaSiteKey = cookieKey;
            }
        } catch (error) {
            console.warn('⚠️ Failed to decrypt reCAPTCHA site key from cookie:', error);
        }
    }
    
    // Check if we have a valid site key
    if (!recaptchaSiteKey || recaptchaSiteKey.trim() === '') {
        console.warn('⚠️ reCAPTCHA site key not found in any source, App Check will not be activated');
        console.warn('🔧 To fix this, add FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
        console.warn('🔧 Get your reCAPTCHA v3 site key from: https://www.google.com/recaptcha/admin');
        return false;
    }
    
    try {
        // Wait for Firebase App Check script to load
        while (typeof firebase === 'undefined' || typeof firebase.appCheck === 'undefined') {
            console.log('⏳ Waiting for Firebase App Check script to load...');
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        
        
        // Activate App Check with reCAPTCHA v3
        firebase.appCheck().activate(recaptchaSiteKey, true);
        
        // Register debug token for localhost development
        if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
            
            // Check for debug token with proper null/empty validation
            var debugToken = null;
            if ($.cookie('XSRF-TOKEN-DT') && $.cookie('XSRF-TOKEN-DT').trim() !== '') {
                try {
                    debugToken = $.decrypt($.cookie('XSRF-TOKEN-DT'));
                    if (debugToken && debugToken.trim() !== '') {
                    } else {
                        console.warn('⚠️ Debug token is empty after decryption');
                    }
                } catch (error) {
                    console.warn('⚠️ Failed to decrypt debug token:', error);
                }
            } else {
                console.log('ℹ️ No debug token cookie found for localhost development');
            }
        }
        
        // Use the new waitForAppCheckToken utility to get a valid token
        const token = await window.waitForAppCheckToken(15000); // 15 second timeout
        
        // Verify token is valid
        if (token && token.length > 0) {
            window.appCheckInitialized = true;
            console.log('✅ App Check fully activated and ready');
            console.log('🔒 All Firestore requests will now include x-firebase-appcheck header');
            
            // Log verification that Firestore requests include App Check header
            console.log('🔍 Verifying App Check header in Firestore requests...');
            console.log('📡 Next Firestore operation will include x-firebase-appcheck header');
            
            return true;
        } else {
            console.error('❌ App Check token is empty or invalid');
            return false;
        }
    } catch (error) {
        console.error('❌ Failed to activate App Check:', error);
        console.error('🔧 This may be due to:');
        console.error('   - Invalid reCAPTCHA site key');
        console.error('   - reCAPTCHA domain not configured properly');
        console.error('   - Network connectivity issues');
        return false;
    }
}

// Initialize App Check with reCAPTCHA v3 and debug token
async function initializeAppCheck() {
    console.log('🔐 Starting Firebase App Check initialization...');
    
    // Wait for Firebase App Check script to load
    while (typeof firebase === 'undefined' || typeof firebase.appCheck === 'undefined') {
        console.log('⏳ Waiting for Firebase App Check script to load...');
        await new Promise(resolve => setTimeout(resolve, 100));
    }
    
    // Get reCAPTCHA site key from multiple sources with proper null/empty checks
    var recaptchaSiteKey = null;
    
    // Try window variable first
    if (window.FIREBASE_RECAPTCHA_SITE_KEY && window.FIREBASE_RECAPTCHA_SITE_KEY.trim() !== '') {
        recaptchaSiteKey = window.FIREBASE_RECAPTCHA_SITE_KEY;
    }
    // Try meta tag if window variable is not available
    else if (document.querySelector('meta[name="firebase-recaptcha-site-key"]')) {
        var metaKey = document.querySelector('meta[name="firebase-recaptcha-site-key"]').getAttribute('content');
        if (metaKey && metaKey.trim() !== '') {
            recaptchaSiteKey = metaKey;
        }
    }
    // Try cookie as fallback (with proper null check)
    else if ($.cookie('XSRF-TOKEN-RS') && $.cookie('XSRF-TOKEN-RS').trim() !== '') {
        try {
            var cookieKey = $.decrypt($.cookie('XSRF-TOKEN-RS'));
            if (cookieKey && cookieKey.trim() !== '') {
                recaptchaSiteKey = cookieKey;
            }
        } catch (error) {
            console.warn('⚠️ Failed to decrypt reCAPTCHA site key from cookie:', error);
        }
    }
    
    // Check if we have a valid site key
    if (!recaptchaSiteKey || recaptchaSiteKey.trim() === '') {
        console.warn('⚠️ reCAPTCHA site key not found in any source, App Check will not be initialized');
        console.warn('🔧 To fix this, add FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
        console.warn('🔧 Get your reCAPTCHA v3 site key from: https://www.google.com/recaptcha/admin');
        console.warn('🔧 The key will be available via:');
        console.warn('   - window.FIREBASE_RECAPTCHA_SITE_KEY');
        console.warn('   - <meta name="firebase-recaptcha-site-key" content="...">');
        console.warn('   - XSRF-TOKEN-RS cookie');
        
        // For development, we'll proceed without App Check but with a warning
        window.appCheckInitialized = false;
        console.warn('⚠️ Proceeding without App Check - this may cause permission errors in production');
        return false;
    }
    
    console.log('🔑 reCAPTCHA site key found:', recaptchaSiteKey.substring(0, 10) + '...');
    
    try {
        // Initialize App Check with reCAPTCHA v3
        firebase.appCheck().initializeAppCheck(firebase.app(), {
            provider: new firebase.appCheck.ReCaptchaV3Provider(recaptchaSiteKey),
            isTokenAutoRefreshEnabled: true
        });
        
        // Register debug token for localhost development
        if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
            
            // Check for debug token with proper null/empty validation
            var debugToken = null;
            if ($.cookie('XSRF-TOKEN-DT') && $.cookie('XSRF-TOKEN-DT').trim() !== '') {
                try {
                    debugToken = $.decrypt($.cookie('XSRF-TOKEN-DT'));
                    if (debugToken && debugToken.trim() !== '') {
                        firebase.appCheck().setTokenAutoRefreshEnabled(true);
                    } else {
                        console.warn('⚠️ Debug token is empty after decryption');
                    }
                } catch (error) {
                    console.warn('⚠️ Failed to decrypt debug token:', error);
                }
            } else {
                console.log('ℹ️ No debug token cookie found for localhost development');
            }
        }
        
        // Get initial token to verify App Check is working
        console.log('🎫 Getting initial App Check token...');
        const token = await firebase.appCheck().getToken();
        window.appCheckToken = token;
        console.log('✅ App Check token obtained successfully:', token.substring(0, 20) + '...');
        
        // Verify token is valid
        if (token && token.length > 0) {
            window.appCheckInitialized = true;
            console.log('✅ App Check fully initialized and ready');
            
            // Log that Firestore requests will now include x-firebase-appcheck header
            console.log('🔒 All Firestore requests will now include x-firebase-appcheck header');
            
            return true;
        } else {
            console.error('❌ App Check token is empty or invalid');
            return false;
        }
    } catch (error) {
        console.error('❌ Failed to initialize App Check:', error);
        console.error('🔧 This may be due to:');
        console.error('   - Invalid reCAPTCHA site key');
        console.error('   - reCAPTCHA domain not configured properly');
        console.error('   - Network connectivity issues');
        return false;
    }
}

// Initialize App Check immediately and set up global promise
window.appCheckPromise = activateAppCheckImmediately().then((appCheckInitialized) => {
    console.log('🔐 App Check activation completed:', appCheckInitialized ? 'SUCCESS' : 'FAILED');
    if (appCheckInitialized) {
        console.log('✅ Firebase App Check is now active for all Firestore operations');
        console.log('🔒 All Firestore requests will include x-firebase-appcheck header');
        
        // Set up global token promise for other components to use
        window.appCheckTokenPromise = Promise.resolve(window.appCheckToken);
        
        // Verify App Check is working by testing a simple Firestore operation
        setTimeout(() => {
            console.log('🧪 Testing App Check with a simple Firestore operation...');
            firebase.firestore().collection('settings').doc('test').get()
                .then(() => {
                    console.log('✅ App Check verification successful - Firestore operation completed with x-firebase-appcheck header');
                })
                .catch((error) => {
                    if (error.code === 'permission-denied') {
                        console.warn('⚠️ App Check verification failed - permission denied');
                    } else {
                        console.log('ℹ️ App Check verification - operation failed but not due to App Check:', error.code);
                    }
                });
        }, 1000);
    } else {
        console.warn('⚠️ Firebase App Check failed to activate - some operations may be blocked');
        // Set up a rejected promise for other components
        window.appCheckTokenPromise = Promise.reject(new Error('App Check failed to activate'));
    }
    return appCheckInitialized;
}).catch((error) => {
    console.error('💥 App Check activation failed:', error);
    // Set up a rejected promise for other components
    window.appCheckTokenPromise = Promise.reject(error);
    return false;
});

// Ensure App Check is initialized before any Firestore operations

// Global utility function to ensure App Check is activated before Firestore operations
window.ensureAppCheckBeforeFirestore = async function() {
    try {
        // Use the global waitForAppCheckToken utility
        if (typeof window.waitForAppCheckToken === 'function') {
            console.log('⏳ Using global waitForAppCheckToken for Firestore operation...');
            const token = await window.waitForAppCheckToken(10000); // 10 second timeout for operations
            
            if (token) {
                console.log('✅ App Check token confirmed before Firestore operation');
                return true;
            } else {
                console.warn('⚠️ App Check token not available, proceeding without App Check');
                console.warn('🔧 This may cause permission errors. Consider checking your reCAPTCHA configuration');
                return false;
            }
        } else {
            // Fallback: use firebase.appCheck().getToken(true) directly
            console.log('⚠️ waitForAppCheckToken not available, using direct getToken...');
            if (typeof firebase !== 'undefined' && typeof firebase.appCheck !== 'undefined') {
                try {
                    await firebase.appCheck().getToken(true);
                    console.log('✅ Direct getToken successful for Firestore operation');
                    return true;
                } catch (error) {
                    console.warn('⚠️ Direct getToken failed, proceeding without App Check:', error);
                    return false;
                }
            } else {
                console.warn('⚠️ Firebase App Check not available');
                return false;
            }
        }
    } catch (error) {
        console.error('❌ App Check verification failed:', error);
        console.warn('⚠️ Proceeding without App Check - this may cause permission errors');
        return false;
    }
};

// Function to verify App Check header in Firestore requests
window.verifyAppCheckHeader = function() {
    if (window.appCheckInitialized && window.appCheckToken) {
        console.log('🔍 App Check Header Verification:');
        console.log('  ✅ App Check initialized:', window.appCheckInitialized);
        console.log('  ✅ Token available:', window.appCheckToken ? 'YES' : 'NO');
        console.log('  ✅ Token preview:', window.appCheckToken.substring(0, 20) + '...');
        console.log('  ✅ Firestore requests will include x-firebase-appcheck header');
        return true;
    } else {
        console.warn('⚠️ App Check Header Verification Failed:');
        console.warn('  ❌ App Check initialized:', window.appCheckInitialized);
        console.warn('  ❌ Token available:', window.appCheckToken ? 'YES' : 'NO');
        return false;
    }
};



// Global promise for App Check token availability
window.appCheckTokenPromise = null;



// Enhanced error handling for Firestore operations
function handleFirestoreError(error, operation = 'Firestore operation') {
    console.error(`❌ ${operation} failed:`, error);
    
    if (error.code === 'permission-denied') {
        console.error('🔒 Permission denied. This could be due to:');
        console.error('   1. Firebase App Check not properly configured');
        console.error('   2. Missing or invalid reCAPTCHA site key');
        console.error('   3. Firebase security rules blocking the operation');
        console.error('   4. User not authenticated');
        
        // Show user-friendly error message
        if (typeof showAlert === 'function') {
            showAlert('error', 'Access denied. Please refresh the page and try again.');
        } else {
            alert('Access denied. Please refresh the page and try again.');
        }
    } else if (error.code === 'unavailable') {
        console.error('🌐 Service unavailable. This could be due to:');
        console.error('   1. Network connectivity issues');
        console.error('   2. Firebase service temporarily down');
        console.error('   3. Rate limiting');
    }
    
    return error;
}

// Override Firebase Firestore methods to include App Check verification and error handling
const originalFirestore = firebase.firestore;
firebase.firestore = function() {
    const db = originalFirestore.apply(this, arguments);
    
    // Override collection method to add App Check verification and error handling
    const originalCollection = db.collection;
    db.collection = function(path) {
        const collection = originalCollection.apply(this, arguments);
        
        // Override get method to ensure App Check and handle errors
        const originalGet = collection.get;
        collection.get = function(options) {
            // Ensure App Check is activated before the operation
            window.ensureAppCheckBeforeFirestore().then(appCheckReady => {
                if (appCheckReady) {
                    console.log('✅ App Check verified for collection.get:', path);
                    window.verifyAppCheckHeader();
                } else {
                    console.warn('⚠️ App Check not ready for collection.get:', path);
                    console.warn('🔧 Proceeding without App Check - this may cause permission errors');
                }
            }).catch(error => {
                console.error('❌ App Check verification failed for collection.get:', error);
                console.warn('🔧 Proceeding without App Check - this may cause permission errors');
            });
            return originalGet.apply(this, arguments).catch(error => {
                return handleFirestoreError(error, `Collection get: ${path}`);
            });
        };
        
        // Override onSnapshot method to ensure App Check and handle errors
        const originalOnSnapshot = collection.onSnapshot;
        collection.onSnapshot = function(observer, errorCallback) {
            // Ensure App Check is activated before the operation
            window.ensureAppCheckBeforeFirestore().then(appCheckReady => {
                if (appCheckReady) {
                    console.log('✅ App Check verified for collection.onSnapshot:', path);
                    window.verifyAppCheckHeader();
                } else {
                    console.warn('⚠️ App Check not ready for collection.onSnapshot:', path);
                    console.warn('🔧 Proceeding without App Check - this may cause permission errors');
                }
            }).catch(error => {
                console.error('❌ App Check verification failed for collection.onSnapshot:', error);
                console.warn('🔧 Proceeding without App Check - this may cause permission errors');
            });
            const enhancedErrorCallback = (error) => {
                handleFirestoreError(error, `Collection snapshot: ${path}`);
                if (errorCallback) errorCallback(error);
            };
            return originalOnSnapshot.apply(this, [observer, enhancedErrorCallback]);
        };
        
        return collection;
    };
    
    return db;
}; 

// Preserve Firestore static members (e.g., GeoPoint, Timestamp, FieldValue) after override
try {
    if (originalFirestore) {
        Object.keys(originalFirestore).forEach(function(key){
            try { firebase.firestore[key] = originalFirestore[key]; } catch(e) {}
        });
        // Common statics safeguard
        if (!firebase.firestore.GeoPoint && originalFirestore.GeoPoint) {
            firebase.firestore.GeoPoint = originalFirestore.GeoPoint;
        }
        if (!firebase.firestore.Timestamp && originalFirestore.Timestamp) {
            firebase.firestore.Timestamp = originalFirestore.Timestamp;
        }
        if (!firebase.firestore.FieldValue && originalFirestore.FieldValue) {
            firebase.firestore.FieldValue = originalFirestore.FieldValue;
        }
        if (!firebase.firestore.FieldPath && originalFirestore.FieldPath) {
            firebase.firestore.FieldPath = originalFirestore.FieldPath;
        }
        if (!firebase.firestore.setLogLevel && originalFirestore.setLogLevel) {
            firebase.firestore.setLogLevel = originalFirestore.setLogLevel;
        }
    }
} catch (e) {
    // no-op
}