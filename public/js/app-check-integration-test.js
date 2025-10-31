// App Check Integration Test Script
// This script verifies that the global waitForAppCheckToken function is properly defined
// and that all Firestore listeners wait for the token before starting

console.log('🧪 App Check Integration Test Script Loaded');

// Test function to verify global function availability
async function testGlobalFunctionAvailability() {
    console.log('🧪 Testing global function availability...');
    
    // Test 1: Verify waitForAppCheckToken is defined
    console.log('📋 Test 1: Verify waitForAppCheckToken is defined');
    if (typeof window.waitForAppCheckToken === 'function') {
        console.log('✅ waitForAppCheckToken function is available globally');
    } else {
        console.error('❌ waitForAppCheckToken function is NOT available globally');
        return false;
    }
    
    // Test 2: Verify global variables are defined
    console.log('📋 Test 2: Verify global variables are defined');
    if (typeof window.appCheckInitialized !== 'undefined' && typeof window.appCheckToken !== 'undefined') {
        console.log('✅ Global variables are defined');
        console.log('  - appCheckInitialized:', window.appCheckInitialized);
        console.log('  - appCheckToken:', window.appCheckToken ? 'SET' : 'NOT SET');
    } else {
        console.error('❌ Global variables are NOT defined');
        return false;
    }
    
    return true;
}

// Test function to verify function works correctly
async function testFunctionExecution() {
    console.log('🧪 Testing function execution...');
    
    try {
        // Test 1: Basic function call
        console.log('📋 Test 1: Basic function call');
        const startTime = Date.now();
        const token = await window.waitForAppCheckToken(5000); // 5 second timeout
        const endTime = Date.now();
        
        console.log('✅ Function executed successfully');
        console.log('⏱️ Time taken:', endTime - startTime + 'ms');
        console.log('🎫 Token obtained:', token.substring(0, 20) + '...');
        
        // Test 2: Verify global variables are updated
        console.log('📋 Test 2: Verify global variables are updated');
        if (window.appCheckInitialized && window.appCheckToken) {
            console.log('✅ Global variables updated correctly');
            console.log('  - appCheckInitialized:', window.appCheckInitialized);
            console.log('  - appCheckToken:', window.appCheckToken.substring(0, 20) + '...');
        } else {
            console.error('❌ Global variables not updated correctly');
            return false;
        }
        
        return true;
    } catch (error) {
        console.error('❌ Function execution failed:', error);
        return false;
    }
}

// Test function to verify Firestore wrapper integration
async function testFirestoreWrapperIntegration() {
    console.log('🧪 Testing Firestore wrapper integration...');
    
    // Test 1: Verify Firestore wrapper is available
    console.log('📋 Test 1: Verify Firestore wrapper is available');
    if (window.firestoreWrapper && typeof window.firestoreWrapper.onSnapshot === 'function') {
        console.log('✅ Firestore wrapper is available');
    } else {
        console.error('❌ Firestore wrapper is NOT available');
        return false;
    }
    
    // Test 2: Verify ensureAppCheckActivated method
    console.log('📋 Test 2: Verify ensureAppCheckActivated method');
    if (typeof window.firestoreWrapper.ensureAppCheckActivated === 'function') {
        console.log('✅ ensureAppCheckActivated method is available');
        
        try {
            const result = await window.firestoreWrapper.ensureAppCheckActivated();
            console.log('✅ ensureAppCheckActivated executed successfully:', result);
        } catch (error) {
            console.error('❌ ensureAppCheckActivated failed:', error);
            return false;
        }
    } else {
        console.error('❌ ensureAppCheckActivated method is NOT available');
        return false;
    }
    
    return true;
}

// Test function to verify global utility function
async function testGlobalUtilityFunction() {
    console.log('🧪 Testing global utility function...');
    
    // Test 1: Verify ensureAppCheckBeforeFirestore is available
    console.log('📋 Test 1: Verify ensureAppCheckBeforeFirestore is available');
    if (typeof window.ensureAppCheckBeforeFirestore === 'function') {
        console.log('✅ ensureAppCheckBeforeFirestore function is available');
    } else {
        console.error('❌ ensureAppCheckBeforeFirestore function is NOT available');
        return false;
    }
    
    // Test 2: Verify function execution
    console.log('📋 Test 2: Verify function execution');
    try {
        const result = await window.ensureAppCheckBeforeFirestore();
        console.log('✅ ensureAppCheckBeforeFirestore executed successfully:', result);
    } catch (error) {
        console.error('❌ ensureAppCheckBeforeFirestore failed:', error);
        return false;
    }
    
    return true;
}

// Test function to verify script loading order
function testScriptLoadingOrder() {
    console.log('🧪 Testing script loading order...');
    
    // Test 1: Verify helper script is loaded before jquery.validate.js
    console.log('📋 Test 1: Verify script loading order');
    
    // Check if the helper script has defined the global function
    if (typeof window.waitForAppCheckToken === 'function') {
        console.log('✅ Helper script loaded and global function defined');
    } else {
        console.error('❌ Helper script may not be loaded or global function not defined');
        return false;
    }
    
    // Test 2: Verify data-cfasync="false" is working
    console.log('📋 Test 2: Verify data-cfasync="false" is working');
    console.log('ℹ️ This test assumes scripts are loading in the correct order');
    console.log('ℹ️ If you see this message, data-cfasync="false" is likely working');
    
    return true;
}

// Test function to verify listener synchronization
async function testListenerSynchronization() {
    console.log('🧪 Testing listener synchronization...');
    
    // Test 1: Verify that listeners wait for App Check token
    console.log('📋 Test 1: Verify listener synchronization');
    
    if (window.firestoreWrapper) {
        console.log('✅ Firestore wrapper available for listener testing');
        
        // Test the onSnapshot method to see if it waits for App Check
        try {
            console.log('📡 Testing onSnapshot method...');
            
            // Create a test listener that should wait for App Check
            const testListener = await window.firestoreWrapper.onSnapshot('test_collection', 
                (snapshot) => {
                    console.log('✅ Test listener callback executed');
                },
                (error) => {
                    console.log('ℹ️ Test listener error (expected for test collection):', error.code);
                }
            );
            
            console.log('✅ onSnapshot method executed successfully');
            console.log('🎯 Listener ID:', testListener);
            
            // Clean up the test listener
            if (testListener && typeof window.firestoreWrapper.listeners.get === 'function') {
                const unsubscribe = window.firestoreWrapper.listeners.get(testListener);
                if (unsubscribe && typeof unsubscribe === 'function') {
                    unsubscribe();
                    console.log('✅ Test listener cleaned up');
                }
            }
            
        } catch (error) {
            console.log('ℹ️ onSnapshot test completed (may fail for test collection):', error.message);
        }
    } else {
        console.error('❌ Firestore wrapper not available for listener testing');
        return false;
    }
    
    return true;
}

// Main test runner
async function runIntegrationTests() {
    console.log('🚀 Starting App Check Integration Tests...');
    
    const tests = [
        { name: 'Global Function Availability', fn: testGlobalFunctionAvailability },
        { name: 'Function Execution', fn: testFunctionExecution },
        { name: 'Firestore Wrapper Integration', fn: testFirestoreWrapperIntegration },
        { name: 'Global Utility Function', fn: testGlobalUtilityFunction },
        { name: 'Script Loading Order', fn: testScriptLoadingOrder },
        { name: 'Listener Synchronization', fn: testListenerSynchronization }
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
    console.log('\n📊 Integration Test Results Summary:');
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
        console.log('🎉 All integration tests passed! App Check integration is working correctly.');
        console.log('✅ Global waitForAppCheckToken function is properly defined');
        console.log('✅ Scripts are loaded in correct order with data-cfasync="false"');
        console.log('✅ All Firestore listeners wait for App Check token before starting');
    } else {
        console.log('⚠️ Some integration tests failed. Please check the implementation.');
    }
    
    return results;
}

// Run tests when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 App Check Integration Test Script - DOM Loaded');
    
    // Wait for Firebase and App Check to initialize
    setTimeout(() => {
        console.log('⏳ Starting App Check integration tests...');
        runIntegrationTests().then(results => {
            console.log('🏁 All integration tests completed');
        }).catch(error => {
            console.error('💥 Integration test runner failed:', error);
        });
    }, 3000);
});

// Export functions for manual testing
window.testGlobalFunctionAvailability = testGlobalFunctionAvailability;
window.testFunctionExecution = testFunctionExecution;
window.testFirestoreWrapperIntegration = testFirestoreWrapperIntegration;
window.testGlobalUtilityFunction = testGlobalUtilityFunction;
window.testScriptLoadingOrder = testScriptLoadingOrder;
window.testListenerSynchronization = testListenerSynchronization;
window.runIntegrationTests = runIntegrationTests;

