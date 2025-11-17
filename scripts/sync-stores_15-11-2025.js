// scripts/sync-stores.js
const { execSync } = require('child_process');
const fs = require('fs');
const path = require('path');

// Chemin vers les fichiers .env des magasins
const envFilesDir = path.join(__dirname, '../env-files');

// Scanner les fichiers .env
const envFiles = fs.readdirSync(envFilesDir)
  .filter(file => file.endsWith('.env'));

console.log(`📁 ${envFiles.length} fichiers .env trouvés`);

// Exécuter la commande Laravel
try {
  execSync('php artisan stores:import-env --path=' + envFilesDir, {
    stdio: 'inherit'
  });
  console.log('✅ Synchronisation terminée');
} catch (error) {
  console.error('❌ Erreur:', error.message);
  process.exit(1);
}