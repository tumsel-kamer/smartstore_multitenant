<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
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