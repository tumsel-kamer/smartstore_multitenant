<?php

// ===== AUTO-CONFIGURATION POUR VERSION MONOPOSTE =====
$envPath = dirname(__DIR__) . '/.env';

if (file_exists($envPath)) {
    $envContent = file_get_contents($envPath);
    $modified = false;
    
    // 1. Générer APP_KEY si manquante
    if (preg_match('/^APP_KEY=(.*)$/m', $envContent, $matches)) {
        if (empty(trim($matches[1]))) {
            $key = 'base64:' . base64_encode(random_bytes(32));
            $envContent = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=' . $key, $envContent);
            $modified = true;
        }
    } else {
        $key = 'base64:' . base64_encode(random_bytes(32));
        $envContent .= "\nAPP_KEY=" . $key . "\n";
        $modified = true;
    }
    
    // 2. Configuration CACHE_DRIVER=file
    if (preg_match('/^CACHE_DRIVER=(.*)$/m', $envContent)) {
        if (!preg_match('/^CACHE_DRIVER=file$/m', $envContent)) {
            $envContent = preg_replace('/^CACHE_DRIVER=.*$/m', 'CACHE_DRIVER=file', $envContent);
            $modified = true;
        }
    } else {
        $envContent .= "\nCACHE_DRIVER=file\n";
        $modified = true;
    }
    
    // 3. Configuration SESSION_DRIVER=file
    if (preg_match('/^SESSION_DRIVER=(.*)$/m', $envContent)) {
        if (!preg_match('/^SESSION_DRIVER=file$/m', $envContent)) {
            $envContent = preg_replace('/^SESSION_DRIVER=.*$/m', 'SESSION_DRIVER=file', $envContent);
            $modified = true;
        }
    } else {
        $envContent .= "\nSESSION_DRIVER=file\n";
        $modified = true;
    }
    
    // 4. Configuration QUEUE_CONNECTION=sync
    if (preg_match('/^QUEUE_CONNECTION=(.*)$/m', $envContent)) {
        if (!preg_match('/^QUEUE_CONNECTION=sync$/m', $envContent)) {
            $envContent = preg_replace('/^QUEUE_CONNECTION=.*$/m', 'QUEUE_CONNECTION=sync', $envContent);
            $modified = true;
        }
    } else {
        $envContent .= "\nQUEUE_CONNECTION=sync\n";
        $modified = true;
    }
    
    // Sauvegarder une seule fois toutes les modifications
    if ($modified) {
        file_put_contents($envPath, $envContent);
    }
}

// Créer les dossiers nécessaires
$storageDirs = [
    dirname(__DIR__) . '/storage/framework/cache/data',
    dirname(__DIR__) . '/storage/framework/sessions',
    dirname(__DIR__) . '/storage/framework/views',
    dirname(__DIR__) . '/storage/logs',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}
// ===== FIN AUTO-CONFIGURATION =====

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();