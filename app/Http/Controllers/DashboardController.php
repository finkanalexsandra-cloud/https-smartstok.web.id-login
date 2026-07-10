<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $totalItems = Item::count();
        $totalUsers = User::count();
        
        $totalStockIn = StockTransaction::where('type', 'IN')->count();
        $totalStockOut = StockTransaction::where('type', 'OUT')->count();

        // Monthly data for the area chart (Current Year)
        $year = date('Y');
        $monthlyTransactions = StockTransaction::select(
                DB::raw('MONTH(tgl) as month'),
                'type',
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('tgl', $year)
            ->groupBy('month', 'type')
            ->get();

        $transactionsByType = [
            'IN' => array_fill(1, 12, 0),
            'OUT' => array_fill(1, 12, 0)
        ];

        foreach ($monthlyTransactions as $transaction) {
            $transactionsByType[$transaction->type][$transaction->month] = $transaction->count;
        }

        $chartData = [
            'months' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'stock_in' => array_values($transactionsByType['IN']),
            'stock_out' => array_values($transactionsByType['OUT'])
        ];

        // Low stock items
        $lowStockItems = Item::whereColumn('stok', '<=', 'min_stok')->take(5)->get();

        // Recent transactions
        $recentTransactions = StockTransaction::with(['item', 'user'])->orderBy('tgl', 'desc')->take(5)->get();

        return view('pages.dashboard.index', compact(
            'totalItems', 'totalUsers', 'totalStockIn', 'totalStockOut', 
            'chartData', 'lowStockItems', 'recentTransactions'
        ));
    }
}
