<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Affiche le formulaire d'upload et la liste des documents existants.
     */
    public function index()
    {
        $documents = auth()->user()->documents()->latest()->get();
        return view('documents.index', compact('documents'));
    }

    /**
     * Gère le téléversement d'un document.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string|in:identity_card,business_license,proof_of_address,other',
            'document_file.0' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240', // 10MB Max
        ]);

        try {
            // Le script JS envoie un fichier à la fois, même en sélection multiple
            $file = $request->file('document_file.0');
            $type = $request->input('document_type');
            $user = $request->user(); // Assumant que l'utilisateur est authentifié

            // Générer un nom de fichier unique
            $filename = $type . '_' . $user->id . '_' . time() . '_' . \Illuminate\Support\Str::random(5) . '.' . $file->getClientOriginalExtension();

            // Stocker le fichier (par ex. dans storage/app/documents)
            $path = $file->storeAs('documents', $filename, 'private');

            // Ici, vous pouvez enregistrer le chemin en base de données
            $document = Document::create([
                'user_id' => $user->id,
                'document_type' => $type,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document téléversé avec succès.',
                'document' => [
                    'id' => $document->id,
                    'name' => $document->original_name,
                    'type_label' => $document->type_label,
                    'size' => $document->formatted_size,
                    'date' => $document->created_at->format('d/m/Y'),
                    'download_url' => route('documents.download', $document->id),
                    'delete_url' => route('documents.destroy', $document->id),
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Échec du téléversement de fichier : ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors du téléversement.'
            ], 500);
        }
    }

    public function download(Document $document)
    {
        abort_if(auth()->id() !== $document->user_id, 403, 'Accès non autorisé.');
        return Storage::disk('private')->download($document->path, $document->original_name);
    }

    public function destroy(Document $document)
    {
        abort_if(auth()->id() !== $document->user_id, 403, 'Accès non autorisé.');

        Storage::disk('private')->delete($document->path);
        $document->delete();

        return response()->json(['success' => true, 'message' => 'Document supprimé avec succès.']);
    }
}