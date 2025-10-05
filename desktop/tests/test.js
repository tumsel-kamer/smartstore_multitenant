const Store = require('electron-store').default;
const keytar = require('keytar');

console.log('Testing electron-store and keytar installation...\n');

// Test 1: Electron Store
try {
    // Initialize store with projectName
    const store = new Store({
        projectName: 'smartstore-desktop',
        name: 'config'
    });
    
    // Clear any previous test data
    store.delete('test-config');
    
    // Set test data
    store.set('test-config', { 
        message: 'Hello World', 
        timestamp: new Date().toISOString(),
        number: 42
    });
    
    // Get test data
    const storedData = store.get('test-config');
    console.log('✅ Electron-store test PASSED');
    console.log('   Stored data:', storedData);
    
    // Show where the store is saved
    console.log('   Store path:', store.path);
    
} catch (error) {
    console.log('❌ Electron-store test FAILED:', error.message);
}

// Test 2: Keytar
async function testKeytar() {
    try {
        const serviceName = 'TestApp';
        const accountName = 'test-user@example.com';
        const testPassword = 'secret-password-123';
        
        // Store password
        await keytar.setPassword(serviceName, accountName, testPassword);
        console.log('✅ Keytar - Password stored successfully');
        
        // Retrieve password
        const retrievedPassword = await keytar.getPassword(serviceName, accountName);
        const passwordMatch = retrievedPassword === testPassword;
        
        if (passwordMatch) {
            console.log('✅ Keytar - Password retrieval test PASSED');
        } else {
            console.log('❌ Keytar - Password retrieval test FAILED: Passwords do not match');
        }
        
        // Find credentials
        const credentials = await keytar.findCredentials(serviceName);
        console.log('✅ Keytar - Found credentials:', credentials.length);
        
        // Clean up - delete test password
        await keytar.deletePassword(serviceName, accountName);
        console.log('✅ Keytar - Cleanup completed');
        
    } catch (error) {
        console.log('❌ Keytar test FAILED:', error.message);
    }
}

// Run the keytar test
testKeytar().then(() => {
    console.log('\n🎉 All tests completed!');
}).catch(error => {
    console.log('\n💥 Tests failed with error:', error);
});