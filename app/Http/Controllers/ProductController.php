<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // ...existing code...
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::user()) {
            abort(403, 'Unauthorized');
        }

        $query = Product::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        // Statistics
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalValue = Product::get()->sum(function($p) {
            return ($p->stock ?? 0) * ($p->price ?? 0);
        });
        $lowStockProducts = Product::where('stock', '<', 10)->count();

        return view('products.index', compact('products', 'totalProducts', 'totalStock', 'totalValue', 'lowStockProducts'));
    }

    /**
     * Show dashboard summary.
     */
    public function dashboard()
    {
        if (!Auth::user()) {
            abort(403, 'Unauthorized');
        }

        $products = Product::all();
        
        // Basic Statistics
        $totalProduk = $products->count();
        $nilaiStok = $products->sum(function($p) {
            return ($p->stock ?? 0) * ($p->price ?? 0);
        });
        $totalUser = \App\Models\User::count();
        
        // Additional Statistics
        $totalStock = Product::sum('stock');
        $averagePrice = $products->avg('price') ?? 0;
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        $outOfStockProducts = Product::where('stock', 0)->count();
        $availableProducts = Product::where('stock', '>', 0)->count();
        
        // Products with low stock
        $lowStockItems = Product::where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();
        
        // Recent products
        $recentProducts = Product::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Top products by value
        $topProductsByValue = Product::get()
            ->map(function($product) {
                return [
                    'product' => $product,
                    'value' => ($product->stock ?? 0) * ($product->price ?? 0)
                ];
            })
            ->sortByDesc('value')
            ->take(5)
            ->pluck('product');
        
        // Statistics for this month
        $thisMonthProducts = Product::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Total transactions (if stock_ins and stock_outs have data)
        $totalStockIns = \App\Models\StockIn::count();
        $totalStockOuts = \App\Models\StockOut::count();
        
        return view('dashboard', compact(
            'products', 
            'totalProduk', 
            'nilaiStok', 
            'totalUser',
            'totalStock',
            'averagePrice',
            'lowStockProducts',
            'outOfStockProducts',
            'availableProducts',
            'lowStockItems',
            'recentProducts',
            'topProductsByValue',
            'thisMonthProducts',
            'totalStockIns',
            'totalStockOuts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Find product by QR code.
     */
    public function findByQrCode(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $product = Product::where('qr_code', $request->qr_code)->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'stock' => $product->stock,
                'price' => $product->price,
                'qr_code' => $product->qr_code,
            ],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update([
            'name' => $request->name,
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}
