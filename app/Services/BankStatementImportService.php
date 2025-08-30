<?php

namespace App\Services;

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\BankStatementImport;
use App\Models\BankDeposit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BankStatementImportService
{
    /**
     * Import bank statement file
     */
    public function import(UploadedFile $file, int $bankAccountId, array $config = []): BankStatementImport
    {
        $bankAccount = BankAccount::findOrFail($bankAccountId);
        $batchId = Str::uuid()->toString();
        
        // Créer l'enregistrement d'import
        $import = BankStatementImport::create([
            'bank_account_id' => $bankAccountId,
            'filename' => $file->getClientOriginalName(),
            'batch_id' => $batchId,
            'total_records' => 0,
            'import_config' => $config,
            'status' => 'processing',
            'imported_by' => Auth::id(),
        ]);

        try {
            // Traiter le fichier selon son extension
            $extension = $file->getClientOriginalExtension();
            $data = match(strtolower($extension)) {
                'csv', 'txt' => $this->processCsvFile($file, $config),
                'xlsx', 'xls' => $this->processExcelFile($file, $config),
                default => throw new \InvalidArgumentException('Format de fichier non supporté'),
            };

            // Mettre à jour le nombre total d'enregistrements
            $import->update(['total_records' => count($data)]);

            DB::beginTransaction();

            $importedCount = 0;
            $matchedCount = 0;

            foreach ($data as $row) {
                $statement = $this->createBankStatement($bankAccount, $row, $batchId, $config);
                
                if ($statement) {
                    $importedCount++;
                    
                    // Tenter de faire correspondre automatiquement
                    if ($this->autoMatchStatement($statement)) {
                        $matchedCount++;
                    }
                }
            }

            $import->update([
                'imported_records' => $importedCount,
                'matched_records' => $matchedCount,
                'status' => 'completed',
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            $import->markFailed($e->getMessage());
            throw $e;
        }

        return $import;
    }

    /**
     * Process CSV file
     */
    private function processCsvFile(UploadedFile $file, array $config): array
    {
        $separator = match($config['separator'] ?? ';') {
            'comma' => ',',
            'tab' => "\t",
            default => ';',
        };

        $hasHeader = $config['has_header'] ?? true;
        $data = [];
        
        if (($handle = fopen($file->getPathname(), 'r')) !== false) {
            $lineNumber = 0;
            
            while (($row = fgetcsv($handle, 1000, $separator)) !== false) {
                $lineNumber++;
                
                // Ignorer la première ligne si c'est un en-tête
                if ($hasHeader && $lineNumber === 1) {
                    continue;
                }
                
                // Vérifier que la ligne a au moins 3 colonnes
                if (count($row) >= 3) {
                    $data[] = $row;
                }
            }
            
            fclose($handle);
        }

        return $data;
    }

    /**
     * Process Excel file
     */
    private function processExcelFile(UploadedFile $file, array $config): array
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $hasHeader = $config['has_header'] ?? true;
        $data = [];
        
        $highestRow = $worksheet->getHighestRow();
        $startRow = $hasHeader ? 2 : 1;
        
        for ($row = $startRow; $row <= $highestRow; $row++) {
            $rowData = [];
            for ($col = 'A'; $col <= 'C'; $col++) {
                $cellValue = $worksheet->getCell($col . $row)->getCalculatedValue();
                $rowData[] = $cellValue;
            }
            
            // Vérifier que la ligne contient des données
            if (!empty(array_filter($rowData))) {
                $data[] = $rowData;
            }
        }

        return $data;
    }

    /**
     * Create bank statement from row data
     */
    private function createBankStatement(BankAccount $bankAccount, array $row, string $batchId, array $config): ?BankStatement
    {
        try {
            // Mapper les colonnes selon la configuration
            $dateColumnIndex = $config['date_column'] ?? 0;
            $descriptionColumnIndex = $config['description_column'] ?? 1;
            $amountColumnIndex = $config['amount_column'] ?? 2;

            // Parser la date
            $dateFormat = $config['date_format'] ?? 'dd/mm/yyyy';
            $dateString = $row[$dateColumnIndex] ?? '';
            $transactionDate = $this->parseDate($dateString, $dateFormat);

            if (!$transactionDate) {
                return null;
            }

            // Parser le montant
            $amountString = $row[$amountColumnIndex] ?? '';
            $amount = $this->parseAmount($amountString, $config);

            if ($amount === null) {
                return null;
            }

            // Déterminer le type de transaction
            $transactionType = $amount >= 0 ? 'deposit' : 'withdrawal';

            // Créer l'enregistrement du relevé bancaire
            return BankStatement::create([
                'bank_account_id' => $bankAccount->id,
                'transaction_date' => $transactionDate,
                'description' => trim($row[$descriptionColumnIndex] ?? ''),
                'amount' => $amount,
                'transaction_type' => $transactionType,
                'reference' => $this->extractReference($row[$descriptionColumnIndex] ?? ''),
                'import_batch' => $batchId,
                'is_matched' => false,
            ]);

        } catch (\Exception $e) {
            // Log l'erreur mais continue le traitement
            \Log::warning('Erreur lors du traitement de la ligne : ' . json_encode($row), [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Parse date string to Carbon instance
     */
    private function parseDate(string $dateString, string $format): ?Carbon
    {
        if (empty($dateString)) {
            return null;
        }

        try {
            return match($format) {
                'dd/mm/yyyy' => Carbon::createFromFormat('d/m/Y', $dateString),
                'mm/dd/yyyy' => Carbon::createFromFormat('m/d/Y', $dateString),
                'yyyy-mm-dd' => Carbon::createFromFormat('Y-m-d', $dateString),
                'dd-mm-yyyy' => Carbon::createFromFormat('d-m-Y', $dateString),
                default => Carbon::parse($dateString),
            };
        } catch (\Exception $e) {
            // Essayer d'autres formats courants
            try {
                return Carbon::parse($dateString);
            } catch (\Exception $e) {
                return null;
            }
        }
    }

    /**
     * Parse amount string to float
     */
    private function parseAmount(string $amountString, array $config): ?float
    {
        if (empty($amountString)) {
            return null;
        }

        // Nettoyer la chaîne
        $cleaned = trim($amountString);
        $cleaned = str_replace([' ', '€', '$', '£'], '', $cleaned);
        
        // Gérer les parenthèses pour les montants négatifs
        $isNegative = false;
        if (preg_match('/^\((.*)\)$/', $cleaned, $matches)) {
            $isNegative = true;
            $cleaned = $matches[1];
        }

        // Gérer le séparateur décimal
        $decimalSeparator = $config['decimal_separator'] ?? ',';
        if ($decimalSeparator === ',') {
            // Format français : 1 234,56
            $cleaned = str_replace(['.'], [''], $cleaned); // Supprimer les séparateurs de milliers
            $cleaned = str_replace([','], ['.'], $cleaned); // Remplacer la virgule par un point
        }

        try {
            $amount = (float) $cleaned;
            return $isNegative ? -$amount : $amount;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Extract reference from description
     */
    private function extractReference(string $description): ?string
    {
        // Patterns courants pour extraire les références
        $patterns = [
            '/REF[:\s]*([A-Z0-9]+)/',
            '/VIR[:\s]*([A-Z0-9]+)/',
            '/CHQ[:\s]*([0-9]+)/',
            '/CB[:\s]*([A-Z0-9]+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, strtoupper($description), $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Auto-match statement with existing deposits
     */
    private function autoMatchStatement(BankStatement $statement): bool
    {
        if ($statement->transaction_type !== 'deposit') {
            return false;
        }

        // Chercher un versement correspondant
        $matchingDeposit = BankDeposit::where('bank_account_id', $statement->bank_account_id)
            ->whereDoesntHave('reconciliationDeposits')
            ->where(function ($query) use ($statement) {
                // Correspondance exacte du montant
                $query->where('amount', $statement->amount)
                      // Et date proche (±5 jours)
                      ->whereBetween('deposit_date', [
                          $statement->transaction_date->subDays(5),
                          $statement->transaction_date->addDays(5)
                      ]);
            })
            ->first();

        if ($matchingDeposit) {
            $statement->markMatched($matchingDeposit->id);
            return true;
        }

        return false;
    }

    /**
     * Get import progress
     */
    public function getImportProgress(string $batchId): array
    {
        $import = BankStatementImport::where('batch_id', $batchId)->first();
        
        if (!$import) {
            return ['status' => 'not_found'];
        }

        return [
            'status' => $import->status,
            'progress_percentage' => $import->progress_percentage,
            'imported_records' => $import->imported_records,
            'total_records' => $import->total_records,
            'matched_records' => $import->matched_records,
            'match_rate' => $import->match_rate,
            'error_message' => $import->error_message,
        ];
    }

    /**
     * Clean up old import data
     */
    public function cleanupOldImports(int $daysOld = 30): int
    {
        $cutoffDate = now()->subDays($daysOld);
        
        // Supprimer les imports anciens et leurs relevés associés
        $oldImports = BankStatementImport::where('created_at', '<', $cutoffDate)->get();
        
        $deletedCount = 0;
        foreach ($oldImports as $import) {
            // Supprimer les relevés de ce lot s'ils ne sont pas rapprochés
            BankStatement::where('import_batch', $import->batch_id)
                ->where('is_matched', false)
                ->delete();
            
            $import->delete();
            $deletedCount++;
        }

        return $deletedCount;
    }
}