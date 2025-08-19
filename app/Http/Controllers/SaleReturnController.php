<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleReturnController extends Controller
{
    public function index()
    {
        $returns = SaleReturn::with(['sale', 'product', 'processedBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('sales.returns.index', compact('returns'));
    }

    public function create(Request $request)
    {
        $sale = null;
        $returns = collect(); // Initialize empty collection
        
        if ($request->filled('sale_id')) {
            $sale = Sale::with(['items.product', 'returns'])->findOrFail($request->sale_id);
            $returns = $sale->returns()->with('product')->get();
        }

        return view('sales.returns.create', compact('sale', 'returns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'returns' => 'required|array',
            'returns.*.sale_item_id' => 'required|exists:sale_items,id',
            'returns.*.quantity_returned' => 'required|integer|min:1',
            'returns.*.reason' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->returns as $returnData) {
                $saleItem = SaleItem::findOrFail($returnData['sale_item_id']);
                
                // Vérifier que la quantité retournée ne dépasse pas la quantité vendue
                $alreadyReturned = SaleReturn::where('sale_item_id', $saleItem->id)
                    ->sum('quantity_returned');
                
                if (($alreadyReturned + $returnData['quantity_returned']) > $saleItem->quantity) {
                    throw new \Exception('Quantité de retour trop élevée pour ' . $saleItem->product->name);
                }

                // Calculer le montant du remboursement
                $refundAmount = ($saleItem->unit_price * $returnData['quantity_returned']);

                // Créer le retour
                SaleReturn::create([
                    'sale_id' => $request->sale_id,
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $saleItem->product_id,
                    'processed_by_user_id' => Auth::id(),
                    'quantity_returned' => $returnData['quantity_returned'],
                    'refund_amount' => $refundAmount,
                    'reason' => $returnData['reason'],
                    'status' => 'completed'
                ]);

                // Remettre en stock
                $saleItem->product->increment('stock_quantity', $returnData['quantity_returned']);
            }

            DB::commit();

            return redirect()->route('sales.returns.index')
                ->with('success', 'Retours traités avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $return = SaleReturn::with(['sale', 'product', 'saleItem', 'processedBy'])->findOrFail($id);
        return view('sales.returns.show', compact('return'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,rejected'
        ]);

        $return = SaleReturn::findOrFail($id);
        $return->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès!');
    }

    public function getSaleDetails($saleId)
    {
        $sale = Sale::with(['items.product', 'returns'])->findOrFail($saleId);
        
        return response()->json([
            'sale' => $sale,
            'items' => $sale->items->map(function ($item) use ($sale) {
                $alreadyReturned = $sale->returns->where('sale_item_id', $item->id)->sum('quantity_returned');
                return [
                    'id' => $item->id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'already_returned' => $alreadyReturned,
                    'available_for_return' => $item->quantity - $alreadyReturned
                ];
            })
        ]);
    }
}