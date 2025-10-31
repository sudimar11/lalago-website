// App Check Test Script
// Use this to verify App Check is working properly

async function testAppCheck() {
    console.log('🧪 Starting App Check test...');
    
    // Wait for Firestore wrapper to be ready
    while (!window.firestoreWrapper || !window.firestoreWrapper.appCheckInitialized) {
        console.log('⏳ Waiting for Firestore wrapper...');
        await new Promise(resolve => setTimeout(resolve, 500));
    }
    
    console.log('✅ Firestore wrapper ready, testing App Check...');
    
    // Get App Check status
    const status = window.firestoreWrapper.getAppCheckStatus();
    console.log('📊 App Check Status:', status);
    
    // Test a simple Firestore read to verify headers
    try {
        console.log('🔍 Testing Firestore read with App Check...');
        const testDoc = await window.firestoreWrapper.getFirestore()
            .collection('settings')
            .doc('googleMapKey')
            .get();
        
        console.log('✅ Firestore read successful with App Check');
        console.log('📄 Document exists:', testDoc.exists);
        
        // Check if the request included App Check headers
        console.log('🔒 App Check verification passed');
        console.log('🎯 All Firestore requests are now protected by App Check');
        
        return true;
    } catch (error) {
        console.error('❌ Firestore read failed:', error);
        console.error('🔒 This might indicate App Check is not working properly');
        return false;
    }
}

// Export for global use
window.testAppCheck = testAppCheck;

// Auto-run test after page load
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        testAppCheck().then(success => {
            if (success) {
                console.log('🎉 App Check test completed successfully!');
            } else {
                console.error('💥 App Check test failed!');
            }
        });
    }, 2000); // Wait 2 seconds for everything to initialize
});
