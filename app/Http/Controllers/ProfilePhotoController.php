<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProfilePhotoController extends Controller
{
    /**
     * Mettre à jour la photo de profil
     */
    public function update(Request $request)
    {
        $request->validate([
            'profile_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // 2 Mo max
        ], [
            'profile_photo.required' => 'Veuillez sélectionner une photo.',
            'profile_photo.image' => 'Le fichier doit être une image.',
            'profile_photo.mimes' => 'Format accepté : JPG, PNG, GIF.',
            'profile_photo.max' => 'La taille maximale est de 2 Mo.',
        ]);

        $user = $request->user();

        // Supprimer l'ancienne photo si elle existe
        if ($user->profile_photo_path && Storage::disk('public')->exists($user->profile_photo_path)) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Traiter et enregistrer la nouvelle photo avec Intervention Image v3
        $file = $request->file('profile_photo');
        
        // Utiliser un nom unique avec timestamp pour éviter le cache
        $filename = 'profile-photos/' . $user->id . '-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();

        // Créer une instance du manager avec le driver GD
        $manager = new ImageManager(new Driver());
        
        // Lire et redimensionner l'image
        $image = $manager->read($file);
        $image->cover(400, 400); // Redimensionne et recadre en 400x400
        
        // Sauvegarder l'image
        $encodedImage = $image->encode();
        Storage::disk('public')->put($filename, (string) $encodedImage);

        // Mettre à jour le chemin dans la base de données
        $user->profile_photo_path = $filename;
        $user->save();

        // Retourner avec un paramètre pour forcer le rafraîchissement côté client
        return redirect()->back()->with([
            'success' => 'Photo de profil mise à jour avec succès !',
            'photo_updated' => true,
            'new_photo_url' => asset('storage/' . $filename) . '?t=' . time()
        ]);
    }

    /**
     * Supprimer la photo de profil
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            // Supprimer le fichier
            if (Storage::disk('public')->exists($user->profile_photo_path)) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }

            // Mettre à jour la base de données
            $user->profile_photo_path = null;
            $user->save();

            return redirect()->back()->with([
                'success' => 'Photo de profil supprimée avec succès !',
                'photo_deleted' => true
            ]);
        }

        return redirect()->back()->with('status', 'Aucune photo de profil à supprimer.');
    }
}