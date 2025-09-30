<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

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
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Traiter et enregistrer la nouvelle photo
        $file = $request->file('profile_photo');
        $filename = 'profile-photos/' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();

        // Option 1 : Avec Intervention Image (redimensionnement)
        // Décommentez si vous avez installé intervention/image
        
        $image = Image::make($file);
        $image->fit(400, 400); // Redimensionne en 400x400
        Storage::disk('public')->put($filename, (string) $image->encode());
        

        // Option 2 : Sans Intervention Image (simple upload)
        $path = $file->storeAs('profile-photos', $user->id . '-' . time() . '.' . $file->getClientOriginalExtension(), 'public');

        // Mettre à jour le chemin dans la base de données
        $user->update([
            'profile_photo_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Photo de profil mise à jour avec succès !');
    }

    /**
     * Supprimer la photo de profil
     */
    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            // Supprimer le fichier
            Storage::disk('public')->delete($user->profile_photo_path);

            // Mettre à jour la base de données
            $user->update([
                'profile_photo_path' => null,
            ]);

            return redirect()->back()->with('success', 'Photo de profil supprimée avec succès !');
        }

        return redirect()->back()->with('status', 'Aucune photo de profil à supprimer.');
    }
}