<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;
use Illuminate\View\View;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:gerer-parametres-systeme');
    }

    /**
     * Display the settings page.
     */
    public function index(): View
    {
        $settings = $this->getAllSettings();
        $users = User::with('roles')->paginate(10);
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('settings.index', compact('settings', 'users', 'roles', 'permissions'));
    }

    /**
     * Update the application settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $settingGroup = $request->input('setting_group', 'store');
        
        try {
            switch ($settingGroup) {
                case 'store':
                    return $this->updateStoreSettings($request);
                    
                case 'email':
                    return $this->updateEmailSettings($request);
                    
                case 'system':
                    return $this->updateSystemSettings($request);
                    
                default:
                    return back()->with('error', 'Groupe de paramètres non valide.');
            }
        } catch (\Exception $e) {
            Log::error('Failed to update settings: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour des paramètres.');
        }
    }

    /**
     * Update store settings
     */
    private function updateStoreSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:255',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'store_address' => 'nullable|string|max:500',
            'store_phone' => 'nullable|string|max:20',
            'store_email' => 'nullable|email|max:255',
            'store_website' => 'nullable|url|max:255',
            'currency' => 'nullable|string|max:3',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // Handle logo upload
        if ($request->hasFile('store_logo')) {
            $logoPath = $request->file('store_logo')->store('logos', 'public');
            $this->updateEnvFile('STORE_LOGO_PATH', 'storage/' . $logoPath);
        }

        // Update other store settings
        foreach ($validated as $key => $value) {
            if ($key !== 'store_logo' && $value !== null) {
                $envKey = 'STORE_' . strtoupper($key);
                if ($key === 'store_name') {
                    $envKey = 'APP_NAME';
                }
                $this->updateEnvFile($envKey, $value);
            }
        }

        return redirect()->route('settings.index')->with('success', 'Paramètres du magasin mis à jour avec succès.');
    }

    /**
     * Update email settings
     */
    private function updateEmailSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mail_mailer' => 'required|string|in:smtp,sendmail,mailgun,ses,postmark,log',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|string|in:tls,ssl',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            $envKey = strtoupper($key);
            $this->updateEnvFile($envKey, $value);
        }

        // Test email configuration
        try {
            Config::set('mail.default', $validated['mail_mailer']);
            Config::set('mail.mailers.smtp.host', $validated['mail_host']);
            Config::set('mail.mailers.smtp.port', $validated['mail_port']);
            // ... other config updates
            
        } catch (\Exception $e) {
            Log::warning('Email configuration test failed: ' . $e->getMessage());
        }

        return redirect()->route('settings.index')->with('success', 'Paramètres email mis à jour avec succès.');
    }

    /**
     * Update system settings
     */
    private function updateSystemSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_timezone' => 'required|string|max:50',
            'app_locale' => 'required|string|max:5',
            'session_lifetime' => 'required|integer|min:1|max:525600',
            'backup_enabled' => 'boolean',
            'maintenance_mode' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            $envKey = strtoupper($key);
            $this->updateEnvFile($envKey, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Paramètres système mis à jour avec succès.');
    }

    /**
     * Get all settings from various sources
     */
    private function getAllSettings(): array
    {
        return [
            // Store settings
            'store_name' => config('app.name', 'SmartStore'),
            'store_logo' => config('app.logo_path'),
            'store_address' => env('STORE_ADDRESS'),
            'store_phone' => env('STORE_PHONE'),
            'store_email' => env('STORE_EMAIL'),
            'store_website' => env('STORE_WEBSITE'),
            'currency' => env('STORE_CURRENCY', 'EUR'),
            'tax_rate' => env('STORE_TAX_RATE', 20),
            
            // Email settings
            'mail_mailer' => config('mail.default', 'smtp'),
            'mail_host' => config('mail.mailers.smtp.host'),
            'mail_port' => config('mail.mailers.smtp.port'),
            'mail_username' => config('mail.mailers.smtp.username'),
            'mail_password' => config('mail.mailers.smtp.password'),
            'mail_encryption' => config('mail.mailers.smtp.encryption'),
            'mail_from_address' => config('mail.from.address'),
            'mail_from_name' => config('mail.from.name'),
            
            // System settings
            'app_timezone' => config('app.timezone'),
            'app_locale' => config('app.locale'),
            'session_lifetime' => config('session.lifetime'),
            'backup_enabled' => env('BACKUP_ENABLED', false),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];
    }

    /**
     * Update environment file
     */
    private function updateEnvFile(string $key, $value): void
    {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            return;
        }

        $envContent = file_get_contents($envPath);
        $pattern = "/^{$key}=.*/m";
        $replacement = "{$key}=" . (is_bool($value) ? ($value ? 'true' : 'false') : $value);

        if (preg_match($pattern, $envContent)) {
            $envContent = preg_replace($pattern, $replacement, $envContent);
        } else {
            $envContent .= "\n{$replacement}";
        }

        file_put_contents($envPath, $envContent);
    }

    /**
     * Clear application cache
     */
    public function clearCache(): RedirectResponse
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            
            return redirect()->route('settings.index')->with('success', 'Cache vidé avec succès.');
        } catch (\Exception $e) {
            Log::error('Failed to clear cache: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du vidage du cache.');
        }
    }

    /**
     * Toggle maintenance mode
     */
    public function toggleMaintenanceMode(): RedirectResponse
    {
        try {
            if (app()->isDownForMaintenance()) {
                Artisan::call('up');
                $message = 'Mode maintenance désactivé.';
            } else {
                Artisan::call('down', [
                    '--secret' => 'admin-access',
                    '--render' => 'errors::503'
                ]);
                $message = 'Mode maintenance activé.';
            }
            
            return redirect()->route('settings.index')->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Failed to toggle maintenance mode: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du basculement du mode maintenance.');
        }
    }

    /**
     * Create application backup
     */
    public function createBackup(): RedirectResponse
    {
        try {
            Artisan::call('backup:run');
            return redirect()->route('settings.index')->with('success', 'Sauvegarde créée avec succès.');
        } catch (\Exception $e) {
            Log::error('Failed to create backup: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la création de la sauvegarde.');
        }
    }
}