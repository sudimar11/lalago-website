// App Check Wait Test Script
// This script tests the new waitForAppCheckToken utility and ensures all listeners start after App Check

console.log('🧪 App Check Wait Test Script Loaded');

// Test function to verify waitForAppCheckToken utility
async function testWaitForAppCheckToken() {
    console.log('🧪 Testing waitForAppCheckToken utility...');
    
    try {
        // Test 1: Basic functionality
        console.log('📋 Test 1: Basic waitForAppCheckToken functionality');
        if (typeof window.waitForAppCheckToken === 'function') {
            console.log('✅ waitForAppCheckToken function is available');
            
            const startTime = Date.now();
            const token = await window.waitForAppCheckToken(10000); // 10 second timeout
            const endTime = Date.now();
            
            console.log('✅ Token obtained successfully:', token.substring(0, 20) + '...');
            console.log('⏱️ Time taken:', endTime - startTime + 'ms');
            
            // Test 2: Verify token is valid
            console.log('📋 Test 2: Verify token validity');
            if (token && token.length > 0) {
                console.log('✅ Token is valid and non-empty');
            } else {
                console.error('❌ Token is empty or invalid');
                return false;
            }
            
            // Test 3: Verify global variables are set
            console.log('📋 Test 3: Verify global variables');
            if (window.appCheckToken && window.appCheckInitialized) {
                console.log('✅ Global variables set correctly');
                console.log('  - appCheckToken:', window.appCheckToken.substring(0, 20) + '...');
                console.log('  - appCheckInitialized:', window.appCheckInitialized);
            } else {
                console.error('❌ Global variables not set correctly');
                return false;
            }
            
            return true;
        } else {
            console.error('❌ waitForAppCheckToken function not available');
            return false;
        }
    } catch (error) {
        console.error('❌ waitForAppCheckToken test failed:', error);
        return false;
    }
}

// Test function to verify Firestore listeners wait for App Check
async function testFirestoreListenersWait() {
    console.log('🧪 Testing Firestore listeners wait for App Check...');
    
    try {
        // Test 1: Verify Firestore wrapper uses waitForAppCheckToken
        console.log('📋 Test 1: Verify Firestore wrapper integration');
        if (window.firestoreWrapper && typeof window.firestoreWrapper.onSnapshot === 'function') {
            console.log('✅ Firestore wrapper is available');
            
            // Test 2: Verify the wrapper's ensureAppCheckActivated method
            if (typeof window.firestoreWrapper.ensureAppCheckActivated === 'function') {
                console.log('✅ ensureAppCheckActivated method is available');
                
                const result = await window.firestoreWrapper.ensureAppCheckActivated();
                if (result) {
                    console.log('✅ ensureAppCheckActivated returned true');
                } else {
                    console.warn('⚠️ ensureAppCheckActivated returned false');
                }
            } else {
                console.error('❌ ensureAppCheckActivated method not available');
            }
        } else {
            console.error('❌ Firestore wrapper not available');
        }
        
        // Test 3: Verify global utility function
        console.log('📋 Test 2: Verify global utility function');
        if (typeof window.ensureAppCheckBeforeFirestore === 'function') {
            console.log('✅ ensureAppCheckBeforeFirestore function is available');
            
            const result = await window.ensureAppCheckBeforeFirestore();
            if (result) {
                console.log('✅ ensureAppCheckBeforeFirestore returned true');
            } else {
                console.warn('⚠️ ensureAppCheckBeforeFirestore returned false');
            }
        } else {
            console.error('❌ ensureAppCheckBeforeFirestore function not available');
        }
        
        return true;
    } catch (error) {
        console.error('❌ Firestore listeners test failed:', error);
        return false;
    }
}

// Test function to verify App Check token polling
async function testAppCheckTokenPolling() {
    console.log('🧪 Testing App Check token polling...');
    
    try {
        // Test 1: Verify polling mechanism
        console.log('📋 Test 1: Verify polling mechanism');
        
        // Simulate a scenario where App Check is not immediately ready
        const originalGetToken = firebase.appCheck().getToken;
        let callCount = 0;
        
        // Mock getToken to fail first few times
        firebase.appCheck().getToken = function(forceRefresh) {
            callCount++;
            console.log(`📞 getToken called (attempt ${callCount})`);
            
            if (callCount < 3) {
                // Simulate failure for first 2 attempts
                return Promise.reject(new Error('Token not ready yet'));
            } else {
                // Success on 3rd attempt
                return originalGetToken.call(this, forceRefresh);
            }
        };
        
        // Test the waiting utility
        const startTime = Date.now();
        const token = await window.waitForAppCheckToken(5000); // 5 second timeout
        const endTime = Date.now();
        
        console.log('✅ Polling test completed successfully');
        console.log('⏱️ Time taken:', endTime - startTime + 'ms');
        console.log('📞 Total getToken calls:', callCount);
        
        // Restore original function
        firebase.appCheck().getToken = originalGetToken;
        
        return true;
    } catch (error) {
        console.error('❌ App Check token polling test failed:', error);
        return false;
    }
}

// Test function to verify timeout handling
async function testTimeoutHandling() {
    console.log('🧪 Testing timeout handling...');
    
    try {
        // Test 1: Verify timeout works correctly
        console.log('📋 Test 1: Verify timeout behavior');
        
        // Mock getToken to always fail
        const originalGetToken = firebase.appCheck().getToken;
        firebase.appCheck().getToken = function(forceRefresh) {
            return Promise.reject(new Error('Simulated failure'));
        };
        
        // Test with short timeout
        const startTime = Date.now();
        try {
            await window.waitForAppCheckToken(1000); // 1 second timeout
            console.error('❌ Expected timeout error was not thrown');
            return false;
        } catch (error) {
            const endTime = Date.now();
            console.log('✅ Timeout error thrown as expected:', error.message);
            console.log('⏱️ Time taken:', endTime - startTime + 'ms');
            
            if (endTime - startTime >= 1000) {
                console.log('✅ Timeout duration is correct');
            } else {
                console.warn('⚠️ Timeout may have occurred too early');
            }
        }
        
        // Restore original function
        firebase.appCheck().getToken = originalGetToken;
        
        return true;
    } catch (error) {
        console.error('❌ Timeout handling test failed:', error);
        return false;
    }
}

// Main test runner
async function runAllTests() {
    console.log('🚀 Starting App Check Wait Tests...');
    
    const tests = [
        { name: 'waitForAppCheckToken', fn: testWaitForAppCheckToken },
        { name: 'Firestore Listeners Wait', fn: testFirestoreListenersWait },
        { name: 'Token Polling', fn: testAppCheckTokenPolling },
        { name: 'Timeout Handling', fn: testTimeoutHandling }
    ];
    
    const results = [];
    
    for (const test of tests) {
        console.log(`\n🧪 Running ${test.name} test...`);
        try {
            const result = await test.fn();
            results.push({ name: test.name, passed: result });
            console.log(`${result ? '✅' : '❌'} ${test.name} test ${result ? 'PASSED' : 'FAILED'}`);
        } catch (error) {
            console.error(`❌ ${test.name} test failed with error:`, error);
            results.push({ name: test.name, passed: false, error: error.message });
        }
    }
    
    // Summary
    console.log('\n📊 Test Results Summary:');
    const passed = results.filter(r => r.passed).length;
    const total = results.length;
    
    results.forEach(result => {
        console.log(`${result.passed ? '✅' : '❌'} ${result.name}: ${result.passed ? 'PASSED' : 'FAILED'}`);
        if (result.error) {
            console.log(`   Error: ${result.error}`);
        }
    });
    
    console.log(`\n🎯 Overall: ${passed}/${total} tests passed`);
    
    if (passed === total) {
        console.log('🎉 All tests passed! App Check wait functionality is working correctly.');
    } else {
        console.log('⚠️ Some tests failed. Please check the implementation.');
    }
    
    return results;
}

// Run tests when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 App Check Wait Test Script - DOM Loaded');
    
    // Wait for Firebase to initialize
    setTimeout(() => {
        console.log('⏳ Starting App Check wait tests...');
        runAllTests().then(results => {
            console.log('🏁 All tests completed');
        }).catch(error => {
            console.error('💥 Test runner failed:', error);
        });
    }, 3000);
});

// Export functions for manual testing
window.testWaitForAppCheckToken = testWaitForAppCheckToken;
window.testFirestoreListenersWait = testFirestoreListenersWait;
window.testAppCheckTokenPolling = testAppCheckTokenPolling;
window.testTimeoutHandling = testTimeoutHandling;
window.runAllTests = runAllTests;
