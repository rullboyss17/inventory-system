<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::user()) {
            abort(403, 'Unauthorized');
        }

        // Get date filters
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        // ========== PRODUCT STATISTICS ==========
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalValue = Product::get()->sum(function($p) {
            return ($p->stock ?? 0) * ($p->price ?? 0);
        });
        $lowStockProducts = Product::where('stock', '<', 10)->count();
        $outOfStockProducts = Product::where('stock', 0)->count();
        $availableProducts = Product::where('stock', '>', 0)->count();

        // Products with low stock
        $lowStockItems = Product::where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->get();

        // Out of stock products
        $outOfStockItems = Product::where('stock', 0)
            ->orderBy('name')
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
            ->take(10)
            ->pluck('product');

        // ========== STOCK MOVEMENT STATISTICS ==========
        // Stock In Statistics
        $totalStockIns = StockIn::count();
        $totalStockInQuantity = StockIn::sum('quantity');
        $stockInsInPeriod = StockIn::whereBetween('date', [$dateFrom, $dateTo])->count();
        $stockInQuantityInPeriod = StockIn::whereBetween('date', [$dateFrom, $dateTo])->sum('quantity');

        // Stock Out Statistics
        $totalStockOuts = StockOut::count();
        $totalStockOutQuantity = StockOut::sum('quantity');
        $stockOutsInPeriod = StockOut::whereBetween('date', [$dateFrom, $dateTo])->count();
        $stockOutQuantityInPeriod = StockOut::whereBetween('date', [$dateFrom, $dateTo])->sum('quantity');

        // Net Movement
        $netMovement = $totalStockInQuantity - $totalStockOutQuantity;
        $netMovementInPeriod = $stockInQuantityInPeriod - $stockOutQuantityInPeriod;

        // ========== PERIOD STATISTICS ==========
        // Stock Ins in period
        $stockInsPeriod = StockIn::with(['product', 'user'])
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->orderBy('date', 'desc')
            ->get();

        // Stock Outs in period
        $stockOutsPeriod = StockOut::with(['product', 'user'])
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->orderBy('date', 'desc')
            ->get();

        // Top products by movement (in period)
        $stockInsByProduct = DB::table('stock_ins')
            ->select('product_id', DB::raw('SUM(quantity) as total_in'))
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $stockOutsByProduct = DB::table('stock_outs')
            ->select('product_id', DB::raw('SUM(quantity) as total_out'))
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $topProductsByMovement = Product::whereIn('id', 
            array_unique(array_merge(
                $stockInsByProduct->pluck('product_id')->toArray(),
                $stockOutsByProduct->pluck('product_id')->toArray()
            ))
        )->get()->map(function($product) use ($stockInsByProduct, $stockOutsByProduct) {
            $totalIn = $stockInsByProduct->get($product->id)->total_in ?? 0;
            $totalOut = $stockOutsByProduct->get($product->id)->total_out ?? 0;
            return [
                'product' => $product,
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'net_movement' => $totalIn - $totalOut
            ];
        })->sortByDesc('net_movement')->take(10);

        // Monthly statistics (last 6 months)
        $monthlyStats = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $monthlyStats[] = [
                'month' => $month->format('M Y'),
                'stock_in' => StockIn::whereBetween('date', [$monthStart, $monthEnd])->sum('quantity'),
                'stock_out' => StockOut::whereBetween('date', [$monthStart, $monthEnd])->sum('quantity'),
            ];
        }

        // ========== SUPPLIER/DESTINATION STATISTICS ==========
        $topSuppliers = StockIn::select('supplier', DB::raw('SUM(quantity) as total'))
            ->whereNotNull('supplier')
            ->where('supplier', '!=', '')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->groupBy('supplier')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $topDestinations = StockOut::select('destination', DB::raw('SUM(quantity) as total'))
            ->whereNotNull('destination')
            ->where('destination', '!=', '')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->groupBy('destination')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return view('reports.index', compact(
            // Product stats
            'totalProducts', 'totalStock', 'totalValue', 'lowStockProducts', 
            'outOfStockProducts', 'availableProducts', 'lowStockItems', 
            'outOfStockItems', 'topProductsByValue',
            // Stock movement stats
            'totalStockIns', 'totalStockInQuantity', 'stockInsInPeriod', 'stockInQuantityInPeriod',
            'totalStockOuts', 'totalStockOutQuantity', 'stockOutsInPeriod', 'stockOutQuantityInPeriod',
            'netMovement', 'netMovementInPeriod',
            // Period data
            'stockInsPeriod', 'stockOutsPeriod', 'topProductsByMovement',
            'monthlyStats', 'topSuppliers', 'topDestinations',
            // Filters
            'dateFrom', 'dateTo'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        //
    }
}
