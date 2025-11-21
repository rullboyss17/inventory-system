<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductMovementController extends Controller
{
    /**
     * Display the product movement information.
     */
    public function index(Request $request)
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Statistics
        $totalProducts = Product::count();
        $totalStockIns = StockIn::count();
        $totalStockOuts = StockOut::count();
        
        // Build query for stock ins
        $stockInsQuery = StockIn::with(['product', 'user']);
        
        // Build query for stock outs
        $stockOutsQuery = StockOut::with(['product', 'user']);

        // Filter by date if provided
        if ($request->has('date_from') && $request->date_from) {
            $stockInsQuery->where('date', '>=', $request->date_from);
            $stockOutsQuery->where('date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $stockInsQuery->where('date', '<=', $request->date_to);
            $stockOutsQuery->where('date', '<=', $request->date_to);
        }

        // Get recent stock ins with relationships
        $stockIns = $stockInsQuery->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'stock_ins_page')
            ->withQueryString();
        
        // Get recent stock outs with relationships
        $stockOuts = $stockOutsQuery->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'stock_outs_page')
            ->withQueryString();

        // Calculate totals
        $totalStockInQuantity = StockIn::sum('quantity');
        $totalStockOutQuantity = StockOut::sum('quantity');
        $netMovement = $totalStockInQuantity - $totalStockOutQuantity;

        return view('product-movements.index', [
            'totalProducts' => $totalProducts,
            'totalStockIns' => $totalStockIns,
            'totalStockOuts' => $totalStockOuts,
            'stockIns' => $stockIns,
            'stockOuts' => $stockOuts,
            'totalStockInQuantity' => $totalStockInQuantity,
            'totalStockOutQuantity' => $totalStockOutQuantity,
            'netMovement' => $netMovement,
        ]);
    }
}






