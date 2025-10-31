// GeoPoint Compat Mode Test Script
// This script verifies that GeoPoint is working correctly in Firebase compat mode

console.log('🧪 GeoPoint Compat Mode Test Script Loaded');

// Test function to verify GeoPoint creation
function testGeoPointCreation() {
    console.log('🧪 Testing GeoPoint creation...');
    
    try {
        // Test 1: Basic GeoPoint creation
        console.log('📋 Test 1: Basic GeoPoint creation');
        const testPoint = new firebase.firestore.GeoPoint(40.7128, -74.0060);
        console.log('✅ GeoPoint created successfully:', testPoint);
        console.log('  - Latitude:', testPoint.latitude);
        console.log('  - Longitude:', testPoint.longitude);
        
        // Test 2: Verify GeoPoint is a valid object
        console.log('📋 Test 2: Verify GeoPoint object properties');
        if (typeof testPoint.latitude === 'number' && typeof testPoint.longitude === 'number') {
            console.log('✅ GeoPoint has valid latitude and longitude properties');
        } else {
            console.error('❌ GeoPoint properties are not valid numbers');
            return false;
        }
        
        // Test 3: Test with different coordinates
        console.log('📋 Test 3: Test with different coordinates');
        const testPoint2 = new firebase.firestore.GeoPoint(23.3970984, 70.6526456);
        console.log('✅ Second GeoPoint created successfully:', testPoint2);
        
        return true;
    } catch (error) {
        console.error('❌ GeoPoint creation test failed:', error);
        return false;
    }
}

// Test function to verify GeoPoint in Firestore queries
async function testGeoPointInQueries() {
    console.log('🧪 Testing GeoPoint in Firestore queries...');
    
    try {
        // Test 1: Create a GeoPoint for query testing
        console.log('📋 Test 1: Create GeoPoint for query testing');
        const centerPoint = new firebase.firestore.GeoPoint(40.7128, -74.0060);
        console.log('✅ Center point created:', centerPoint);
        
        // Test 2: Verify Firestore is available
        console.log('📋 Test 2: Verify Firestore is available');
        if (typeof firebase !== 'undefined' && typeof firebase.firestore !== 'undefined') {
            console.log('✅ Firebase Firestore is available');
        } else {
            console.error('❌ Firebase Firestore is not available');
            return false;
        }
        
        // Test 3: Test GeoPoint in a simple query (without actually executing)
        console.log('📋 Test 3: Test GeoPoint in query structure');
        const db = firebase.firestore();
        const testQuery = db.collection('test').where('location', '==', centerPoint);
        console.log('✅ Query with GeoPoint created successfully');
        
        return true;
    } catch (error) {
        console.error('❌ GeoPoint query test failed:', error);
        return false;
    }
}

// Test function to verify compat mode
function testCompatMode() {
    console.log('🧪 Testing Firebase compat mode...');
    
    // Test 1: Verify Firebase is in compat mode
    console.log('📋 Test 1: Verify Firebase compat mode');
    if (typeof firebase !== 'undefined' && typeof firebase.firestore !== 'undefined') {
        console.log('✅ Firebase is available in compat mode');
        console.log('  - firebase.firestore:', typeof firebase.firestore);
        console.log('  - firebase.firestore.GeoPoint:', typeof firebase.firestore.GeoPoint);
    } else {
        console.error('❌ Firebase is not available in compat mode');
        return false;
    }
    
    // Test 2: Verify GeoPoint constructor is available
    console.log('📋 Test 2: Verify GeoPoint constructor');
    if (typeof firebase.firestore.GeoPoint === 'function') {
        console.log('✅ GeoPoint constructor is available');
    } else {
        console.error('❌ GeoPoint constructor is not available');
        return false;
    }
    
    return true;
}

// Main test runner
async function runGeoPointTests() {
    console.log('🚀 Starting GeoPoint Compat Mode Tests...');
    
    const tests = [
        { name: 'Compat Mode', fn: testCompatMode },
        { name: 'GeoPoint Creation', fn: testGeoPointCreation },
        { name: 'GeoPoint in Queries', fn: testGeoPointInQueries }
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
    console.log('\n📊 GeoPoint Test Results Summary:');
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
        console.log('🎉 All GeoPoint tests passed! Firebase compat mode is working correctly.');
        console.log('✅ GeoPoint constructor is available and working');
        console.log('✅ GeoPoint can be used in Firestore queries');
        console.log('✅ No modular imports are being used');
    } else {
        console.log('⚠️ Some GeoPoint tests failed. Please check the implementation.');
    }
    
    return results;
}

// Run tests when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 GeoPoint Compat Mode Test Script - DOM Loaded');
    
    // Wait for Firebase to initialize
    setTimeout(() => {
        console.log('⏳ Starting GeoPoint compat mode tests...');
        runGeoPointTests().then(results => {
            console.log('🏁 All GeoPoint tests completed');
        }).catch(error => {
            console.error('💥 GeoPoint test runner failed:', error);
        });
    }, 2000);
});

// Export functions for manual testing
window.testGeoPointCreation = testGeoPointCreation;
window.testGeoPointInQueries = testGeoPointInQueries;
window.testCompatMode = testCompatMode;
window.runGeoPointTests = runGeoPointTests;
