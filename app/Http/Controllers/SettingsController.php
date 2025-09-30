<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Affiche la page principale des paramètres.
     *
     * @return View
     */
    public function index(): View
    {
        // Données factices pour l'instant. Remplacez par vos vrais paramètres.
        $settings = [
            'store_name' => config('app.name', 'SmartStore'),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];
        $users = []; // Vous pouvez charger les utilisateurs si nécessaire pour l'onglet utilisateurs
        $roles = []; // Vous pouvez charger les rôles si nécessaire pour l'onglet rôles

        // Retourne la vue principale des paramètres
        return view('settings.index', compact('settings', 'users', 'roles'));
    }

    /**
     * Affiche la page de gestion des sauvegardes.
     *
     * @return View
     */
    public function backups(): View
    {
        // Cette méthode retourne simplement la vue. 
        // La logique de récupération des fichiers sera gérée par Electron.
        return view('settings.backups');
    }
}