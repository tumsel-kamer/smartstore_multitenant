<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Enums\SaleStatus;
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
            'returns' => 'required|array|min:1',
            'returns.*.sale_item_id' => 'required|exists:sale_items,id',
            'returns.*.quantity_returned' => 'required|integer|min:1',
            'returns.*.reason' => 'nullable|string|max:255',
        ]);

        $sale = Sale::findOrFail($request->sale_id);

        // Add a business rule: prevent returns on cancelled sales.
        if ($sale->status === SaleStatus::Cancelled) {
            return back()->withErrors(['error' => 'Impossible de retourner des articles pour une vente annulée.']);
        }

        $returnItemsData = collect($request->returns);
        $saleItemIds = $returnItemsData->pluck('sale_item_id');

        // Eager load sale items with their products to prevent N+1 queries.
        $saleItems = SaleItem::with('product')
            ->whereIn('id', $saleItemIds)
            ->where('sale_id', $sale->id) // Security check: ensure items belong to the sale.
            ->get()
            ->keyBy('id');

        // Get all previous returns for these items in a single, efficient query.
        $existingReturns = SaleReturn::whereIn('sale_item_id', $saleItemIds)
            ->select('sale_item_id', DB::raw('SUM(quantity_returned) as total_returned'))
            ->groupBy('sale_item_id')
            ->get()
            ->keyBy('sale_item_id');

        DB::beginTransaction();
        try {
            foreach ($returnItemsData as $returnData) {
                $saleItem = $saleItems->get($returnData['sale_item_id']);

                if (!$saleItem) {
                    throw new \Exception("Article de vente invalide fourni.");
                }
                
                $alreadyReturned = $existingReturns->get($saleItem->id)->total_returned ?? 0;
                
                if (($alreadyReturned + $returnData['quantity_returned']) > $saleItem->quantity) {
                    throw new \Exception('Quantité de retour trop élevée pour ' . $saleItem->product->name . '. Vendus: ' . $saleItem->quantity . ', déjà retournés: ' . $alreadyReturned);
                }

                $refundAmount = $saleItem->unit_price * $returnData['quantity_returned'];

                SaleReturn::create([
                    'sale_id' => $sale->id,
                    'sale_item_id' => $saleItem->id,
                    'product_id' => $saleItem->product_id,
                    'processed_by_user_id' => Auth::id(),
                    'quantity_returned' => $returnData['quantity_returned'],
                    'refund_amount' => $refundAmount,
                    'reason' => $returnData['reason'],
                    'status' => 'completed' // Or another appropriate default
                ]);

                $saleItem->product->increment('quantity', $returnData['quantity_returned']);
            }

            DB::commit();

            return redirect()->route('sales.returns.index')
                ->with('success', 'Retours traités avec succès!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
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