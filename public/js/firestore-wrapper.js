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
        // Initializing Firestore Wrapper...
        
        // Wait for Firebase to be available
        while (!window.firebase || !window.firebase.firestore) {
            // Waiting for Firebase...
            await new Promise(resolve => setTimeout(resolve, 100));
        }
        
        this.db = firebase.firestore();
        this.projectId = firebase.app().options.projectId;
        // Firestore initialized for project
        
        // Wait for App Check to be fully initialized
        // Waiting for App Check initialization...
        if (window.appCheckPromise) {
            try {
                const appCheckReady = await window.appCheckPromise;
                if (appCheckReady) {
                    this.appCheckInitialized = true;
                    this.appCheckToken = window.appCheckToken;
                    // App Check confirmed, token available
                } else {
                    console.warn('⚠️ App Check initialization failed, proceeding without App Check');
                    console.warn('🔧 This may cause permission errors. Consider adding FIREBASE_RECAPTCHA_SITE_KEY to your .env file');
                }
            } catch (error) {
                console.warn('⚠️ App Check promise failed, proceeding without App Check:', error);
            }
        } else {
            console.warn('⚠️ App Check promise not available, proceeding without App Check');
        }
        
        // Firestore Wrapper fully initialized
        
        // Verify App Check headers are ready
        this.verifyAppCheckHeaders();
        
        return true;
    }

    async onSnapshot(path, callback, errorCallback = null) {
        const listenerId = this.generateListenerId();
        
        // Setting up Firestore listener
        
        // CRITICAL: Wait for App Check token before setting up any listeners
        try {
            // CRITICAL: Waiting for App Check token before setting up listener...
            
            // Use the global waitForAppCheckToken utility
            if (typeof window.waitForAppCheckToken === 'function') {
                // Using global waitForAppCheckToken utility...
                const token = await window.waitForAppCheckToken(15000); // 15 second timeout for listeners
                
                if (token) {
                    // App Check token ready, proceeding with listener setup
                    console.log('✅ App Check token ready for listener setup');
                } else {
                    console.warn('⚠️ App Check token not available for listener, proceeding without App Check');
                    console.warn('🔧 This may cause permission errors. Consider checking your reCAPTCHA configuration');
                }
            } else {
                // Fallback: use firebase.appCheck().getToken(true) directly
                // waitForAppCheckToken not available, using direct getToken...
                if (typeof firebase !== 'undefined' && typeof firebase.appCheck !== 'undefined') {
                    try {
                        await firebase.appCheck().getToken(true);
                        // Direct getToken successful, proceeding with listener setup
                        console.log('✅ Direct getToken successful for listener setup');
                    } catch (error) {
                        console.warn('⚠️ Direct getToken failed for listener, proceeding without App Check:', error);
                    }
                } else {
                    console.warn('⚠️ Firebase App Check not available for listener, proceeding without App Check');
                }
            }
        } catch (error) {
            console.error('❌ Failed to get App Check token for listener:', error);
            console.warn('⚠️ Proceeding without App Check token - this may cause permission errors');
            // Don't throw error, allow listener to proceed without App Check
        }
        
        try {
            const collectionRef = this.db.collection(path);
            
            const unsubscribe = collectionRef.onSnapshot(
                (snapshot) => {
                    // Data received for listener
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
            
            // Listener registered successfully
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

    // Ensure App Check is activated before any Firestore operations
    async ensureAppCheckActivated() {
        if (!this.appCheckInitialized) {
            // App Check not initialized, waiting for activation...
            
            try {
                // Use the global waitForAppCheckToken utility
                if (typeof window.waitForAppCheckToken === 'function') {
                    // Using global waitForAppCheckToken utility...
                    const token = await window.waitForAppCheckToken(10000); // 10 second timeout
                    
                    if (token) {
                        this.appCheckInitialized = true;
                        this.appCheckToken = token;
                        // App Check activated successfully via global utility
                        return true;
                    } else {
                        console.warn('⚠️ App Check token not available, proceeding without App Check');
                        return false;
                    }
                } else {
                    // Fallback: use firebase.appCheck().getToken(true) directly
                    // waitForAppCheckToken not available, using direct getToken...
                    if (typeof firebase !== 'undefined' && typeof firebase.appCheck !== 'undefined') {
                        try {
                            const token = await firebase.appCheck().getToken(true);
                            this.appCheckInitialized = true;
                            this.appCheckToken = token;
                            // App Check activated successfully via direct getToken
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
                console.error('❌ App Check activation failed:', error);
                console.warn('⚠️ Proceeding without App Check - this may cause permission errors');
                return false;
            }
        }
        return true;
    }

    // Get App Check status for debugging
    getAppCheckStatus() {
        return {
            initialized: this.appCheckInitialized,
            token: this.appCheckToken ? this.appCheckToken.substring(0, 20) + '...' : null,
            hasPromise: !!window.appCheckPromise
        };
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
            // App Check verification completed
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
        // Firestore Wrapper ready
    }).catch(error => {
        console.error('💥 Failed to initialize Firestore Wrapper:', error);
    });
});
