<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();
    
        // Sales Statistics
        $salesToday = Transaction::whereDate('created_at', $today)->sum('total');
        $salesThisMonth = Transaction::where('created_at', '>=', $thisMonth)->sum('total');
        $salesLastMonth = Transaction::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->sum('total');
        
        $transactionsToday = Transaction::whereDate('created_at', $today)->count();
        $transactionsThisMonth = Transaction::where('created_at', '>=', $thisMonth)->count();
        
        // Average transaction value
        $avgTransactionToday = $transactionsToday > 0 ? $salesToday / $transactionsToday : 0;
        $avgTransactionThisMonth = $transactionsThisMonth > 0 ? $salesThisMonth / $transactionsThisMonth : 0;

        // Sales growth
        $salesGrowth = $salesLastMonth > 0 
            ? (($salesThisMonth - $salesLastMonth) / $salesLastMonth) * 100 
            : 0;

        // Top selling products (last 30 days)
        $topProducts = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.created_at', '>=', Carbon::now()->subDays(30))
            ->select('products.id', 'products.name', DB::raw('SUM(transaction_items.quantity) as total_sold'), DB::raw('SUM(transaction_items.subtotal) as total_revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Low stock products
        $lowStockProducts = Product::where('stock', '<=', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        // Out of stock products
        $outOfStockProducts = Product::where('stock', 0)->count();

        // Recent transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(5)
            ->get();

        // Sales chart data (last 7 days)
        $salesChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $sales = Transaction::whereDate('created_at', $date)->sum('total');
            $salesChartData[] = [
                'date' => $date->format('d M'),
                'sales' => $sales
            ];
        }

        // Total products and cashiers
        $totalProducts = Product::count();
        $totalCashiers = User::role('kasir')->count();
        $totalInventoryValue = Product::sum(DB::raw('price * stock'));

        return view('dashboard', compact(
            'salesToday',
            'salesThisMonth',
            'salesLastMonth',
            'transactionsToday',
            'transactionsThisMonth',
            'avgTransactionToday',
            'avgTransactionThisMonth',
            'salesGrowth',
            'topProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'recentTransactions',
            'salesChartData',
            'totalProducts',
            'totalCashiers',
            'totalInventoryValue'
        ));
    }
}


