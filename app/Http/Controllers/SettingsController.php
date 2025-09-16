<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // For now, we'll assume settings are stored in the config.
        // A better approach would be a dedicated settings model or a package like spatie/laravel-settings.
        $settings = [
            'store_name' => config('app.name', 'SmartStore'),
            'store_logo' => config('app.logo_path'),
            // Add other settings here
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Update the application settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        // This is a simplified example. For a real application, you would
        // use a more robust solution like a settings package or a database table.
        
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:255',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // Add validation for other settings
        ]);

        try {
            // This is placeholder logic. You would implement your actual setting-saving logic here.
            // For example: Setting::set('key', 'value');

            if ($request->hasFile('store_logo')) {
                $path = $request->file('store_logo')->store('logos', 'public');
                // You would save the path to your settings store.
            }

            return redirect()->route('settings.index')->with('success', 'Paramètres mis à jour avec succès.');

        } catch (\Exception $e) {
            Log::error('Failed to update settings: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors de la mise à jour des paramètres.');
        }
    }
}
