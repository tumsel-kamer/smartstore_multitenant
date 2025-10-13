<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // 1. Importer la façade PDF
use App\Models\Sale; // 2. Importer les modèles dont vous avez besoin (exemple)
use App\Models\Customer;
use App\Models\expense;

class ExportController extends Controller
{
    /**
     * Exporte les rapports au format PDF.
     */
    public function exportReportsPdf(Request $request) // La méthode est déjà appelée par votre route API
    {
        // 3. Récupérer les données que vous voulez afficher dans le PDF
        // Par exemple, les 10 dernières ventes.
        $sales = Sale::with('customer', 'user')
            ->latest()
            ->take(10)
            ->get();
        $data = [
            'title' => 'Rapport des Ventes Récentes',
            'date' => date('d/m/Y'),
            'sales' => $sales
        ];

        // 4. Charger la vue Blade avec les données
        // La vue sera créée à l'étape suivante.
        $pdf = Pdf::loadView('reports.pdf.sales-report', $data);

        // 5. Renvoyer le PDF pour téléchargement dans le navigateur (ou ici, dans Electron)
        // Le nom du fichier sera 'rapport-ventes-recentes.pdf'
        return $pdf->download('rapport-ventes-recentes.pdf');
    }

    /**
     * Exporte les rapports au format Excel.
     */
    public function exportReportsExcel(Request $request)
    {
        // Mettez ici votre logique de génération Excel
        // Par exemple, avec une librairie comme Laravel Excel   
        // Exemple simple :
        // return Excel::download(new ReportsExport, 'rapports.xlsx');

        // Pour le test, on peut retourner une réponse simple
        return response()->json(['message' => 'Exportation Excel en cours...']);
    }
}
