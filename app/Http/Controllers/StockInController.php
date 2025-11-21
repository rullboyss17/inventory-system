<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $query = StockIn::with(['product', 'user']);

        // Filter by date if provided
        if ($request->has('date_from') && $request->date_from) {
            $query->where('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->where('date', '<=', $request->date_to);
        }

        // Search by product name
        if ($request->has('search') && $request->search) {
            $query->whereHas('product', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $stockIns = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Statistics
        $totalStockIns = StockIn::count();
        $totalQuantity = StockIn::sum('quantity');
        $thisMonthQuantity = StockIn::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('quantity');

        return view('stock-ins.index', compact('stockIns', 'totalStockIns', 'totalQuantity', 'thisMonthQuantity'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $products = Product::orderBy('name')->get();
        return view('stock-ins.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'supplier' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        DB::transaction(function() use ($request) {
            $stockIn = StockIn::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'supplier' => $request->supplier,
                'notes' => $request->notes,
                'date' => $request->date,
                'user_id' => Auth::id(),
            ]);

            // Update product stock
            $product = Product::findOrFail($request->product_id);
            $product->increment('stock', $request->quantity);
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stock masuk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockIn $stockIn)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $stockIn->load(['product', 'user']);
        return view('stock-ins.show', compact('stockIn'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockIn $stockIn)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockIn $stockIn)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockIn $stockIn)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        DB::transaction(function() use ($stockIn) {
            // Restore product stock
            $product = $stockIn->product;
            $product->decrement('stock', $stockIn->quantity);
            
            $stockIn->delete();
        });

        return redirect()->route('stock-ins.index')->with('success', 'Stock masuk berhasil dihapus');
    }
}
