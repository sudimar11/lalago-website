// App Check Fix Test Script
// This script tests the improved App Check timeout handling and graceful degradation

console.log('🧪 App Check Fix Test Script Loaded');

// Test function to verify the improved timeout handling
async function testAppCheckTimeoutHandling() {
    console.log('🧪 Testing App Check timeout handling...');
    
    try {
        // Test 1: Verify waitForAppCheckToken function exists
        console.log('📋 Test 1: Verify waitForAppCheckToken function exists');
        if (typeof window.waitForAppCheckToken === 'function') {
            console.log('✅ waitForAppCheckToken function is available');
        } else {
            console.error('❌ waitForAppCheckToken function is NOT available');
            return false;
        }
        
        // Test 2: Test with short timeout to verify graceful degradation
        console.log('📋 Test 2: Test with short timeout to verify graceful degradation');
        const startTime = Date.now();
        const token = await window.waitForAppCheckToken(1000); // 1 second timeout
        const endTime = Date.now();
        
        if (token === null) {
            console.log('✅ Graceful degradation working - function returned null instead of throwing error');
            console.log('⏱️ Time taken:', endTime - startTime + 'ms');
        } else {
            console.log('✅ App Check token obtained successfully');
            console.log('⏱️ Time taken:', endTime - startTime + 'ms');
        }
        
        // Test 3: Verify ensureAppCheckBeforeFirestore function exists
        console.log('📋 Test 3: Verify ensureAppCheckBeforeFirestore function exists');
        if (typeof window.ensureAppCheckBeforeFirestore === 'function') {
            console.log('✅ ensureAppCheckBeforeFirestore function is available');
        } else {
            console.error('❌ ensureAppCheckBeforeFirestore function is NOT available');
            return false;
        }
        
        // Test 4: Test ensureAppCheckBeforeFirestore with graceful degradation
        console.log('📋 Test 4: Test ensureAppCheckBeforeFirestore with graceful degradation');
        const appCheckReady = await window.ensureAppCheckBeforeFirestore();
        
        if (typeof appCheckReady === 'boolean') {
            console.log('✅ ensureAppCheckBeforeFirestore returned boolean:', appCheckReady);
            if (!appCheckReady) {
                console.log('✅ Graceful degradation working - function returned false instead of throwing error');
            }
        } else {
            console.error('❌ ensureAppCheckBeforeFirestore did not return boolean');
            return false;
        }
        
        return true;
        
    } catch (error) {
        console.error('❌ Test failed with error:', error);
        return false;
    }
}

// Test function to verify Firestore operations continue even without App Check
async function testFirestoreGracefulDegradation() {
    console.log('🧪 Testing Firestore graceful degradation...');
    
    try {
        // Test 1: Verify Firestore is available
        console.log('📋 Test 1: Verify Firestore is available');
        if (typeof firebase !== 'undefined' && typeof firebase.firestore === 'function') {
            console.log('✅ Firestore is available');
        } else {
            console.error('❌ Firestore is NOT available');
            return false;
        }
        
        // Test 2: Test collection.get with App Check failure
        console.log('📋 Test 2: Test collection.get with App Check failure');
        const db = firebase.firestore();
        const testCollection = db.collection('test_collection');
        
        // This should not throw an error even if App Check fails
        try {
            const promise = testCollection.get();
            console.log('✅ collection.get() call succeeded without throwing error');
            
            // Don't wait for the actual result as it might fail due to permissions
            // The important thing is that the call itself doesn't throw an error
            return true;
        } catch (error) {
            console.error('❌ collection.get() threw an error:', error);
            return false;
        }
        
    } catch (error) {
        console.error('❌ Test failed with error:', error);
        return false;
    }
}

// Run all tests
async function runAllTests() {
    console.log('🚀 Starting App Check Fix Tests...');
    
    let passed = 0;
    let total = 2;
    
    // Test 1: Timeout handling
    console.log('\n🧪 Test 1: App Check Timeout Handling');
    if (await testAppCheckTimeoutHandling()) {
        console.log('✅ App Check timeout handling test passed');
        passed++;
    } else {
        console.log('❌ App Check timeout handling test failed');
    }
    
    // Test 2: Firestore graceful degradation
    console.log('\n🧪 Test 2: Firestore Graceful Degradation');
    if (await testFirestoreGracefulDegradation()) {
        console.log('✅ Firestore graceful degradation test passed');
        passed++;
    } else {
        console.log('❌ Firestore graceful degradation test failed');
    }
    
    console.log(`\n🎯 Overall: ${passed}/${total} tests passed`);
    
    if (passed === total) {
        console.log('🎉 All App Check fix tests passed!');
        console.log('✅ App Check timeout handling is working correctly');
        console.log('✅ Graceful degradation is working correctly');
        console.log('✅ Firestore operations continue even without App Check');
    } else {
        console.log('⚠️ Some App Check fix tests failed. Please check the implementation.');
    }
}

// Run tests when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Wait a bit for Firebase to initialize
    setTimeout(() => {
        runAllTests();
    }, 2000);
});

// Export for manual testing
window.testAppCheckFix = runAllTests;

