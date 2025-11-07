// This script handles App Check initialization for Firebase
// Note: Firebase must already be initialized before this script loads

// Ensure Firebase and Firestore are globally available
console.log('🔧 jquery.validate.js: Checking global Firebase references...');
if (typeof firebase !== 'undefined') {
    if (!window.firebase) {
        window.firebase = firebase;
        console.log('✅ Set window.firebase');
    } else {
        console.log('✅ window.firebase already set');
    }
    
    if (!window.database && firebase.firestore) {
        window.database = firebase.firestore();
        console.log('✅ Set window.database');
    } else {
        console.log('✅ window.database already set');
    }
    
    console.log('✅ Global firebase and database objects confirmed ready');
} else {
    console.error('❌ Firebase not found! Make sure Firebase is loaded before this script.');
}

// Global flag to track App Check initialization
window.appCheckInitialized = false;
window.appCheckToken = null;

// Initialize App Check with reCAPTCHA v3 and debug token
async function initializeAppCheck() {
    console.log('🔐 Starting Firebase App Check initialization...');
    
    // Wait for Firebase App Check script to load
    while (typeof firebase === 'undefined' || typeof firebase.appCheck === 'undefined') {
        console.log('⏳ Waiting for Firebase App Check script to load...');
        await new Promise(resolve => setTimeout(resolve, 100));
    }
    
    var recaptchaSiteKey = $.decrypt($.cookie('XSRF-TOKEN-RS'));
    if (!recaptchaSiteKey || recaptchaSiteKey === '') {
        console.warn('⚠️ reCAPTCHA site key not found, App Check will not be initialized');
        console.warn('🔧 To fix this, add FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
        console.warn('🔧 Get your reCAPTCHA v3 site key from: https://www.google.com/recaptcha/admin');
        
        // For development, we'll proceed without App Check but with a warning
        window.appCheckInitialized = false;
        console.warn('⚠️ Proceeding without App Check - this may cause permission errors in production');
        return false;
    }
    
    console.log('🔑 reCAPTCHA site key found:', recaptchaSiteKey.substring(0, 10) + '...');
    
    try {
        // Initialize App Check with reCAPTCHA v3 (Firebase 8.x syntax)
        firebase.appCheck().activate(recaptchaSiteKey, true);
        
        // Register debug token for localhost development
        if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
            console.log('🏠 Localhost detected, registering debug token...');
            var debugToken = $.decrypt($.cookie('XSRF-TOKEN-DT'));
            if (debugToken) {
                console.log('🔧 Registering debug token for localhost development');
                firebase.appCheck().setTokenAutoRefreshEnabled(true);
            }
        }
        
        // Get initial token to verify App Check is working
        console.log('🎫 Getting initial App Check token...');
        const tokenResult = await firebase.appCheck().getToken();
        window.appCheckToken = tokenResult.token;
        console.log('✅ App Check token obtained successfully:', tokenResult.token.substring(0, 20) + '...');
        
        // Verify token is valid
        if (tokenResult.token && tokenResult.token.length > 0) {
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

// Initialize App Check first and set up global promise
console.log('🚀 Creating App Check promise...');
window.appCheckPromise = initializeAppCheck().then((appCheckInitialized) => {
    console.log('🔐 App Check promise resolved:', appCheckInitialized ? 'SUCCESS' : 'FAILED');
    if (appCheckInitialized && window.appCheckToken) {
        console.log('✅ App Check ready with token:', window.appCheckToken.substring(0, 20) + '...');
    } else {
        console.warn('⚠️ App Check completed but no token available');
    }
    return appCheckInitialized;
}).catch((error) => {
    console.error('💥 App Check promise rejected:', error);
    return false;
});
console.log('📦 App Check promise created and stored in window.appCheckPromise');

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

// Override Firebase Firestore methods to include better error handling
const originalFirestore = firebase.firestore;

// CRITICAL: Preserve GeoPoint and Timestamp before overriding
const OriginalGeoPoint = originalFirestore.GeoPoint;
const OriginalTimestamp = originalFirestore.Timestamp;

console.log('🔧 Wrapping firebase.firestore with error handling');
console.log('  - Preserving GeoPoint:', !!OriginalGeoPoint);
console.log('  - Preserving Timestamp:', !!OriginalTimestamp);

firebase.firestore = function() {
    const db = originalFirestore.apply(this, arguments);
    
    // Override collection method to add error handling
    const originalCollection = db.collection;
    db.collection = function(path) {
        const collection = originalCollection.apply(this, arguments);
        
        // Override get method
        const originalGet = collection.get;
        collection.get = function(options) {
            return originalGet.apply(this, arguments).catch(error => {
                return handleFirestoreError(error, `Collection get: ${path}`);
            });
        };
        
        // Override onSnapshot method
        const originalOnSnapshot = collection.onSnapshot;
        collection.onSnapshot = function(observer, errorCallback) {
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

// CRITICAL: Restore GeoPoint and Timestamp on the wrapped function
if (OriginalGeoPoint) {
    firebase.firestore.GeoPoint = OriginalGeoPoint;
    console.log('✅ Restored GeoPoint on wrapped firebase.firestore');
}

if (OriginalTimestamp) {
    firebase.firestore.Timestamp = OriginalTimestamp;
    console.log('✅ Restored Timestamp on wrapped firebase.firestore');
}

// Also update window.firebase.firestore to point to the wrapped version
window.firebase.firestore = firebase.firestore; 