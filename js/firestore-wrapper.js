// Firestore Wrapper Utility
class FirestoreWrapper {
    constructor() {
        this.appCheckInitialized = false;
        this.appCheckToken = null;
        this.db = null;
        this.projectId = null;
        this.listeners = new Map();
    }

    async initialize() {
        console.log('🔧 Initializing Firestore Wrapper...');
        
        // Wait for Firebase to be available
        while (!window.firebase || !window.firebase.firestore) {
            console.log('⏳ Waiting for Firebase...');
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        
        this.db = firebase.firestore();
        this.projectId = firebase.app().options.projectId;
        console.log('📊 Firestore initialized for project:', this.projectId);
        
        // Wait for App Check to be fully initialized (with timeout)
        console.log('⏳ Waiting for App Check initialization...');
        console.log('🔍 Checking window.appCheckPromise:', window.appCheckPromise ? 'EXISTS' : 'NOT FOUND');
        
        if (window.appCheckPromise) {
            try {
                console.log('⏱️ Starting 5-second timeout race for App Check...');
                // Add timeout to prevent infinite waiting
                const timeoutPromise = new Promise((resolve) => {
                    setTimeout(() => {
                        console.warn('⏰ App Check timeout reached (5 seconds)');
                        resolve(false);
                    }, 5000);
                });
                
                const appCheckReady = await Promise.race([window.appCheckPromise, timeoutPromise]);
                console.log('🏁 Promise race completed. App Check ready:', appCheckReady);
                
                if (appCheckReady) {
                    this.appCheckInitialized = true;
                    this.appCheckToken = window.appCheckToken;
                    console.log('✅ App Check confirmed, token available:', this.appCheckToken ? this.appCheckToken.substring(0, 20) + '...' : 'NONE');
                    console.log('🔒 Firestore requests will include x-firebase-appcheck header');
                } else {
                    console.warn('⚠️ App Check initialization timeout or returned false, proceeding without App Check');
                    console.warn('🔧 This may cause permission errors. Consider adding FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
                }
            } catch (error) {
                console.warn('⚠️ App Check promise failed, proceeding without App Check:', error);
            }
        } else {
            console.warn('⚠️ App Check promise not available at initialization time, proceeding without App Check');
            console.warn('💡 This is normal if jquery.validate.js hasn\'t loaded yet');
        }
        
        console.log('🎯 Firestore Wrapper fully initialized');
        
        // Verify App Check headers are ready
        this.verifyAppCheckHeaders();
        
        return true;
    }

    onSnapshot(path, callback, errorCallback = null) {
        const listenerId = this.generateListenerId();
        
        console.log(`📡 Setting up Firestore listener for: ${path}`);
        
        try {
            const collectionRef = this.db.collection(path);
            
            const unsubscribe = collectionRef.onSnapshot(
                (snapshot) => {
                    console.log(`✅ Data received for listener ${listenerId}:`, path);
                    callback(snapshot);
                },
                (error) => {
                    console.error(`❌ Listener error for ${listenerId}:`, error);
                    this.handleFirestoreError(error, `Snapshot listener: ${path}`);
                    if (errorCallback) errorCallback(error);
                }
            );
            
            // Store the unsubscribe function
            this.listeners.set(listenerId, unsubscribe);
            
            console.log(`🎯 Listener ${listenerId} registered successfully for: ${path}`);
            return listenerId;
            
        } catch (error) {
            console.error(`❌ Failed to set up listener for ${path}:`, error);
            this.handleFirestoreError(error, `Listener setup: ${path}`);
            if (errorCallback) errorCallback(error);
            return null;
        }
    }

    generateListenerId() {
        return 'listener_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
    }

    getFirestore() {
        return this.db;
    }

    // Enhanced error handling method
    handleFirestoreError(error, operation = 'Firestore operation') {
        console.error(`❌ ${operation} failed:`, error);
        
        if (error.code === 'permission-denied') {
            console.error('🔒 Permission denied. This could be due to:');
            console.error('   1. Firebase App Check not properly configured');
            console.error('   2. Missing or invalid reCAPTCHA site key');
            console.error('   3. Firebase security rules blocking the operation');
            console.error('   4. User not authenticated');
            
            // Provide specific guidance based on the error
            if (!this.appCheckInitialized) {
                console.error('🔧 SOLUTION: Add FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
                console.error('🔧 Get your reCAPTCHA v3 site key from: https://www.google.com/recaptcha/admin');
            }
            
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
        } else if (error.code === 'not-found') {
            console.error('📄 Document or collection not found');
        } else if (error.code === 'already-exists') {
            console.error('⚠️ Document already exists');
        }
        
        return error;
    }

    // Method to verify App Check headers in network requests
    verifyAppCheckHeaders() {
        if (this.appCheckInitialized && this.appCheckToken) {
            console.log('🔒 App Check verification:');
            console.log('  ✅ App Check initialized:', this.appCheckInitialized);
            console.log('  ✅ Token available:', this.appCheckToken ? 'YES' : 'NO');
            console.log('  ✅ Token preview:', this.appCheckToken.substring(0, 20) + '...');
            console.log('  ✅ Firestore requests will include x-firebase-appcheck header');
            return true;
        } else {
            console.warn('⚠️ App Check verification failed:');
            console.warn('  ❌ App Check initialized:', this.appCheckInitialized);
            console.warn('  ❌ Token available:', this.appCheckToken ? 'YES' : 'NO');
            return false;
        }
    }

    // Method to get current App Check status
    getAppCheckStatus() {
        return {
            initialized: this.appCheckInitialized,
            tokenAvailable: !!this.appCheckToken,
            tokenPreview: this.appCheckToken ? this.appCheckToken.substring(0, 20) + '...' : 'NONE',
            projectId: this.projectId
        };
    }
}

window.firestoreWrapper = new FirestoreWrapper();

document.addEventListener('DOMContentLoaded', () => {
    window.firestoreWrapper.initialize().then(() => {
        console.log('🎉 Firestore Wrapper ready');
    }).catch(error => {
        console.error('💥 Failed to initialize Firestore Wrapper:', error);
    });
});
