<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\SalesExport;
use App\Exports\CustomersExport;
use App\Exports\ProductsExport;
use App\Exports\ExpensesExport;
use App\Exports\OrdersExport;
use App\Exports\QuotesExport;
use App\Exports\ReceivablesExport;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Quote;
use App\Models\Receivable;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    /**
     * Map of export types to their corresponding classes and permissions.
     *
     * @var array
     */
    protected const EXPORT_TYPES = [
        'sales' => ['class' => SalesExport::class, 'permission' => 'exporter-ventes'],
        'customers' => ['class' => CustomersExport::class, 'permission' => 'exporter-clients'],
        'products' => ['class' => ProductsExport::class, 'permission' => 'exporter-produits'],
        'expenses' => ['class' => ExpensesExport::class, 'permission' => 'exporter-depenses'],
        'orders' => ['class' => OrdersExport::class, 'permission' => 'exporter-commandes'],
        'quotes' => ['class' => QuotesExport::class, 'permission' => 'exporter-devis'],
        'receivables' => ['class' => ReceivablesExport::class, 'permission' => 'exporter-creances'],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Return the list of available exports.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $availableExports = [];
        foreach (self::EXPORT_TYPES as $type => $details) {
            if (Auth::user()->can($details['permission'])) {
                $availableExports[] = [
                    'type' => $type,
                    'label' => ucfirst($type),
                ];
            }
        }

        return response()->json(['exports' => $availableExports]);
    }

    /**
     * Handle a single export request.
     *
     * @param string $type
     * @param Request $request
     * @return BinaryFileResponse|\Illuminate\Http\JsonResponse
     */
    public function export(string $type, Request $request)
    {
        if (!array_key_exists($type, self::EXPORT_TYPES)) {
            return response()->json(['message' => 'Type d\'export non valide.'], 404);
        }

        $exportConfig = self::EXPORT_TYPES[$type];

        if (!Auth::user()->can($exportConfig['permission'])) {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        $exportClass = $exportConfig['class'];
        $filters = $request->all();
        $filename = "export_{$type}_" . now()->format('Y-m-d_His') . '.xlsx';

        try {
            // Check if the export class exists
            if (!class_exists($exportClass)) {
                 Log::error("Export class not found: {$exportClass}");
                 // For now, let's return a placeholder response for missing export classes
                 return response()->json(['message' => "La fonctionnalité d'export pour '{$type}' est en cours de développement."], 501);
            }
            
            return Excel::download(new $exportClass($filters), $filename);

        } catch (\Exception $e) {
            Log::error("Erreur d'export pour le type '{$type}': " . $e->getMessage());
            return response()->json(['message' => 'Une erreur est survenue lors de la génération de l\'export.'], 500);
        }
    }

    /**
     * Handle a bulk export request (multiple types in a ZIP).
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\JsonResponse
     */
    public function bulkExport(Request $request)
    {
        $validated = $request->validate([
            'types' => 'required|array|min:1',
            'types.*' => 'string|in:' . implode(',', array_keys(self::EXPORT_TYPES)),
            'filters' => 'nullable|array',
        ]);

        $zipFileName = 'bulk_export_' . now()->format('Y-m-d_His') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        // Ensure temp directory exists
        File::ensureDirectoryExists(dirname($zipPath));

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            return response()->json(['message' => 'Impossible de créer le fichier ZIP.'], 500);
        }

        foreach ($validated['types'] as $type) {
            if (!array_key_exists($type, self::EXPORT_TYPES)) {
                continue;
            }
            $exportConfig = self::EXPORT_TYPES[$type];
            if (Auth::user()->can($exportConfig['permission'])) {
                $exportClass = $exportConfig['class'];
                $filters = $validated['filters'][$type] ?? [];
                $filename = "{$type}.xlsx";

                // Store the Excel file temporarily to add it to the zip
                Excel::store(new $exportClass($filters), $filename, 'temp');
                $zip->addFile(storage_path('app/temp/' . $filename), $filename);
            }
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}


