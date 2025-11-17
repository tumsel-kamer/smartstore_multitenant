<?php

namespace App\Http\Controllers;

use App\Models\BankDeposit;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BankDepositController extends Controller
{
    public function index()
    {
        $deposits = BankDeposit::with(['bankAccount', 'depositor'])
            ->orderBy('deposit_date', 'desc')
            ->paginate(20);
            
        return view('banking.deposits.index', compact('deposits'));
    }

    public function create()
    {
        $bankAccounts = BankAccount::where('is_active', true)->get();
        
        // Vérifier s'il y a au moins un compte bancaire actif
        if ($bankAccounts->isEmpty()) {
            return redirect()->route('banking.accounts.index')
                ->with('warning', 'Veuillez créer au moins un compte bancaire actif avant d\'enregistrer un versement.');
        }
        
        return view('banking.deposits.create', compact('bankAccounts'));
    }

    public function store(Request $request)
    {
        // Validation renforcée avec messages personnalisés
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01|max:999999999.99',
            'deposit_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|string|in:cash,check,transfer,card|max:50',
            'description' => 'nullable|string|max:500',
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'bank_account_id.required' => 'Veuillez sélectionner un compte bancaire.',
            'bank_account_id.exists' => 'Le compte bancaire sélectionné n\'existe pas.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre valide.',
            'amount.min' => 'Le montant doit être supérieur à 0.',
            'amount.max' => 'Le montant ne peut pas dépasser 999 999 999,99.',
            'deposit_date.required' => 'La date du versement est obligatoire.',
            'deposit_date.date' => 'La date du versement doit être une date valide.',
            'deposit_date.before_or_equal' => 'La date du versement ne peut pas être dans le futur.',
            'payment_method.required' => 'Veuillez sélectionner la nature du versement.',
            'payment_method.in' => 'La nature du versement sélectionnée est invalide.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'proof_document.file' => 'Le document de preuve doit être un fichier valide.',
            'proof_document.mimes' => 'Le document de preuve doit être au format PDF, JPG, JPEG, PNG, DOC ou DOCX.',
            'proof_document.max' => 'Le document de preuve ne peut pas dépasser 5 MB.',
        ]);

        try {
            DB::beginTransaction();
            
            // Vérifier que le compte bancaire est actif
            $bankAccount = BankAccount::where('id', $validated['bank_account_id'])
                ->where('is_active', true)
                ->firstOrFail();
                
            // Gestion du fichier
            $proofDocumentPath = null;
            if ($request->hasFile('proof_document')) {
                $file = $request->file('proof_document');
                $fileName = time() . '_' . $file->getClientOriginalName();
                
                // Stocker dans le dossier 'deposits' du disque 'public'
                $proofDocumentPath = $file->storeAs('deposits', $fileName, 'public');
            }

            // Préparer les données pour l'insertion
            $depositData = [
                'bank_account_id' => $validated['bank_account_id'],
                'amount' => $validated['amount'],
                'deposit_date' => $validated['deposit_date'],
                'description' => $validated['description'] ?? null,
                'method' => $validated['payment_method'], // Une seule colonne maintenant
                'proof_document' => $proofDocumentPath,
                // Générer une référence unique
                'reference' => 'DEP' . date('YmdHis') . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT),
                'deposited_by' => auth()->id(),
                'status' => 'pending',
            ];
                      
            // Créer le versement
            $deposit = BankDeposit::create($depositData);

            // Mettre à jour le solde du compte bancaire
            $bankAccount->current_balance += $validated['amount'];
            $bankAccount->save();
            
            // Log pour debug
            Log::info('Versement créé avec succès', [
                'deposit_id' => $deposit->id,
                'amount' => $validated['amount'],
                'account_id' => $bankAccount->id,
                'new_balance' => $bankAccount->current_balance
            ]);
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement créé avec succès. Référence: ' . $deposit->reference);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Erreur de validation lors de la création du versement', [
                'errors' => $e->errors(),
                'input' => $request->all()
            ]);
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création du versement', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return back()->with('error', 'Erreur lors de la création du versement: ' . $e->getMessage())
                        ->withInput();
        }
    }

    public function show($id)
    {
        $deposit = BankDeposit::with(['bankAccount', 'depositor', 'verifier'])->findOrFail($id);
        return view('banking.deposits.show', compact('deposit'));
    }

    public function edit($id)
    {
        $deposit = BankDeposit::findOrFail($id);
        $bankAccounts = BankAccount::where('is_active', true)->get();
        
        return view('banking.deposits.edit', compact('deposit', 'bankAccounts'));
    }

    public function update(Request $request, $id)
    {
        $deposit = BankDeposit::findOrFail($id);
        
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'amount' => 'required|numeric|min:0.01|max:999999999.99',
            'deposit_date' => 'required|date|before_or_equal:today',
            'payment_method' => 'required|string|in:cash,check,transfer,card|max:50',
            'description' => 'nullable|string|max:500',
            'status' => 'required|in:pending,verified,rejected',
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ], [
            'bank_account_id.required' => 'Veuillez sélectionner un compte bancaire.',
            'bank_account_id.exists' => 'Le compte bancaire sélectionné n\'existe pas.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre valide.',
            'amount.min' => 'Le montant doit être supérieur à 0.',
            'amount.max' => 'Le montant ne peut pas dépasser 999 999 999,99.',
            'deposit_date.required' => 'La date du versement est obligatoire.',
            'deposit_date.date' => 'La date du versement doit être une date valide.',
            'deposit_date.before_or_equal' => 'La date du versement ne peut pas être dans le futur.',
            'payment_method.required' => 'Veuillez sélectionner la nature du versement.',
            'payment_method.in' => 'La nature du versement sélectionnée est invalide.',
            'description.max' => 'La description ne peut pas dépasser 500 caractères.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut sélectionné est invalide.',
            'proof_document.file' => 'Le document de preuve doit être un fichier valide.',
            'proof_document.mimes' => 'Le document de preuve doit être au format PDF, JPG, JPEG, PNG, DOC ou DOCX.',
            'proof_document.max' => 'Le document de preuve ne peut pas dépasser 5 MB.',
        ]);

        try {
            DB::beginTransaction();
            
            $oldAmount = $deposit->amount;
            $oldAccountId = $deposit->bank_account_id;
            
            // Gestion du fichier
            $proofDocumentPath = $deposit->proof_document;
            if ($request->hasFile('proof_document')) {
                // Supprimer l'ancien fichier s'il existe
                if ($deposit->proof_document) {
                    Storage::disk('public')->delete($deposit->proof_document);
                }
                
                $file = $request->file('proof_document');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $proofDocumentPath = $file->storeAs('deposits', $fileName, 'public');
            }
            
            // Si le compte a changé, ajuster les soldes
            if ($oldAccountId != $validated['bank_account_id']) {
                // Retirer l'ancien montant de l'ancien compte
                $oldAccount = BankAccount::find($oldAccountId);
                if ($oldAccount) {
                    $oldAccount->current_balance -= $oldAmount;
                    $oldAccount->save();
                }
                
                // Ajouter le nouveau montant au nouveau compte
                $newAccount = BankAccount::find($validated['bank_account_id']);
                if ($newAccount && $newAccount->is_active) {
                    $newAccount->current_balance += $validated['amount'];
                    $newAccount->save();
                } else {
                    throw new \Exception('Le compte bancaire sélectionné n\'est pas actif.');
                }
            } elseif ($oldAmount != $validated['amount']) {
                // Seul le montant a changé
                $difference = $validated['amount'] - $oldAmount;
                $account = BankAccount::find($validated['bank_account_id']);
                if ($account && $account->is_active) {
                    $account->current_balance += $difference;
                    $account->save();
                }
            }
            
            $updateData = [
                'bank_account_id' => $validated['bank_account_id'],
                'amount' => $validated['amount'],
                'deposit_date' => $validated['deposit_date'],
                'description' => $validated['description'] ?? null,
                'method' => $validated['payment_method'], // Une seule colonne maintenant
                'status' => $validated['status'],
                'proof_document' => $proofDocumentPath,
            ];

            $deposit->update($updateData);
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement mis à jour avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la mise à jour du versement', [
                'deposit_id' => $id,
                'message' => $e->getMessage(),
                'input' => $request->all()
            ]);
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                        ->withInput();
        }
    }

    public function destroy($id)
    {
        $deposit = BankDeposit::findOrFail($id);
        
        try {
            DB::beginTransaction();
            
            // Supprimer le fichier associé s'il existe
            if ($deposit->proof_document) {
                Storage::disk('public')->delete($deposit->proof_document);
            }
            
            // Restaurer le solde du compte
            $bankAccount = BankAccount::find($deposit->bank_account_id);
            if ($bankAccount) {
                $bankAccount->current_balance -= $deposit->amount;
                $bankAccount->save();
            }
            
            $deposit->delete();
            
            DB::commit();
            
            return redirect()->route('banking.deposits.index')
                ->with('success', 'Versement supprimé avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la suppression du versement', [
                'deposit_id' => $id,
                'message' => $e->getMessage()
            ]);
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}