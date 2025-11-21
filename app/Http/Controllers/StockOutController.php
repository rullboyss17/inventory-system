<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $query = StockOut::with(['product', 'user']);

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

        $stockOuts = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Statistics
        $totalStockOuts = StockOut::count();
        $totalQuantity = StockOut::sum('quantity');
        $thisMonthQuantity = StockOut::whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('quantity');

        return view('stock-outs.index', compact('stockOuts', 'totalStockOuts', 'totalQuantity', 'thisMonthQuantity'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('stock-outs.create', compact('products'));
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
            'destination' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        // Check if product has enough stock
        $product = Product::findOrFail($request->product_id);
        if ($product->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock]);
        }

        DB::transaction(function() use ($request) {
            $stockOut = StockOut::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'destination' => $request->destination,
                'notes' => $request->notes,
                'date' => $request->date,
                'user_id' => Auth::id(),
            ]);

            // Update product stock
            $product = Product::findOrFail($request->product_id);
            $product->decrement('stock', $request->quantity);
        });

        return redirect()->route('stock-outs.index')->with('success', 'Stock keluar berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOut $stockOut)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $stockOut->load(['product', 'user']);
        return view('stock-outs.show', compact('stockOut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOut $stockOut)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOut $stockOut)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOut $stockOut)
    {
        if (!Auth::user() || !(Auth::user()->isWarehouse() || Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        DB::transaction(function() use ($stockOut) {
            // Restore product stock
            $product = $stockOut->product;
            $product->increment('stock', $stockOut->quantity);
            
            $stockOut->delete();
        });

        return redirect()->route('stock-outs.index')->with('success', 'Stock keluar berhasil dihapus');
    }
}
