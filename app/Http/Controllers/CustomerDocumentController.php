<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerDocumentController extends Controller
{
    /**
     * Afficher tous les documents d'un client
     */
    public function index(Customer $customer)
    {
        $documents = $customer->documents()
            ->with('uploadedBy')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Calculer la taille totale des documents
        $totalSize = $customer->documents()->sum('file_size');

        return view('customers.documents.index', compact('customer', 'documents', 'totalSize'));
    }

    /**
     * Uploader un nouveau document
     */
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'category' => 'required|in:contract,invoice,quote,correspondence,technical,legal,other'
        ]);

        $file = $request->file('file');
        
        // Générer un nom unique pour le fichier
        $originalName = $file->getClientOriginalName();
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        
        // Stocker le fichier dans le dossier customer_documents/{customer_id}
        $filePath = $file->storeAs('customer_documents/' . $customer->id, $fileName, 'private');
        
        // Créer l'enregistrement en base
        $document = CustomerDocument::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'title' => $request->title ?: $originalName,
            'description' => $request->description,
            'category' => $request->category,
            'file_name' => $originalName,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ]);

        return redirect()
            ->route('customers.documents.index', $customer)
            ->with('success', 'Document uploadé avec succès.');
    }

    /**
     * Télécharger un document
     */
    public function download(Customer $customer, CustomerDocument $document)
    {
        // Vérifier que le document appartient au bon client
        if ($document->customer_id !== $customer->id) {
            abort(404);
        }

        // Vérifier que le fichier existe
        if (!Storage::disk('private')->exists($document->file_path)) {
            return redirect()
                ->route('customers.documents.index', $customer)
                ->with('error', 'Le fichier est introuvable.');
        }

        return response()->download(
            Storage::disk('private')->path($document->file_path),
            $document->file_name
        );
    }

    /**
     * Supprimer un document
     */
    public function destroy(Customer $customer, CustomerDocument $document)
    {
        // Vérifier que le document appartient au bon client
        if ($document->customer_id !== $customer->id) {
            abort(404);
        }

        // Supprimer le fichier du stockage
        if (Storage::disk('private')->exists($document->file_path)) {
            Storage::disk('private')->delete($document->file_path);
        }

        // Supprimer l'enregistrement de la base
        $document->delete();

        return redirect()
            ->route('customers.documents.index', $customer)
            ->with('success', 'Document supprimé avec succès.');
    }

    /**
     * API: Obtenir les statistiques des documents d'un client
     */
    public function getDocumentStats(Customer $customer)
    {
        $stats = [
            'total_documents' => $customer->documents()->count(),
            'total_size' => $customer->documents()->sum('file_size'),
            'by_category' => $customer->documents()
                ->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category'),
            'by_month' => $customer->documents()
                ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->take(6)
                ->pluck('count', 'month'),
            'recent_uploads' => $customer->documents()
                ->where('created_at', '>=', now()->subDays(7))
                ->count()
        ];

        return response()->json($stats);
    }

    /**
     * API: Rechercher des documents
     */
    public function search(Customer $customer, Request $request)
    {
        $query = $customer->documents()->with('user:id,name');

        // Recherche par titre ou nom de fichier
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('file_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtrer par catégorie
        if ($request->filled('category')) {
            $query->where('category', $request->get('category'));
        }

        // Filtrer par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->get('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->get('date_to'));
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'documents' => $documents->items(),
            'pagination' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'per_page' => $documents->perPage(),
                'total' => $documents->total()
            ]
        ]);
    }

    /**
     * Prévisualiser un document (pour les images et PDFs)
     */
    public function preview(Customer $customer, CustomerDocument $document)
    {
        // Vérifier que le document appartient au bon client
        if ($document->customer_id !== $customer->id) {
            abort(404);
        }

        // Vérifier que le fichier existe
        if (!Storage::disk('private')->exists($document->file_path)) {
            abort(404, 'Fichier introuvable.');
        }

        // Vérifier si le type de fichier peut être prévisualisé
        $previewableTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        
        if (!in_array($document->mime_type, $previewableTypes)) {
            return redirect()
                ->route('customers.documents.download', [$customer, $document]);
        }

        return response()->file(
            Storage::disk('private')->path($document->file_path),
            [
                'Content-Type' => $document->mime_type,
                'Content-Disposition' => 'inline; filename="' . $document->file_name . '"'
            ]
        );
    }

    /**
     * Mettre à jour les métadonnées d'un document
     */
    public function updateMetadata(Request $request, Customer $customer, CustomerDocument $document)
    {
        // Vérifier que le document appartient au bon client
        if ($document->customer_id !== $customer->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'category' => 'required|in:contract,invoice,quote,correspondence,technical,legal,other'
        ]);

        $document->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Métadonnées mises à jour avec succès.',
            'document' => $document
        ]);
    }
}