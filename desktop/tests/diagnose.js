console.log('Diagnosing electron-store import...\n');

const electronStore = require('electron-store');
console.log('Full electron-store export:', electronStore);
console.log('Type of export:', typeof electronStore);
console.log('Keys in export:', Object.keys(electronStore));

// Check if it's a class/constructor
if (typeof electronStore === 'function') {
    console.log('✅ Store is a constructor function');
    try {
        const store = new electronStore({ projectName: 'test' });
        console.log('✅ Store instance created successfully');
    } catch (e) {
        console.log('❌ Error creating store:', e.message);
    }
} else {
    console.log('❌ Store is not a constructor function');
    
    // Check for default export
    if (electronStore.default && typeof electronStore.default === 'function') {
        console.log('✅ Found default export that is a constructor');
        try {
            const store = new electronStore.default({ projectName: 'test' });
            console.log('✅ Store instance created successfully via default');
        } catch (e) {
            console.log('❌ Error creating store via default:', e.message);
        }
    }
}