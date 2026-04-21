<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $totalTransactions = Transaction::count();
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();
        
        $totalSales = Transaction::sum('grand_total');
        $todaySales = Transaction::whereDate('created_at', $today)->sum('grand_total');

        $totalProducts = Product::sum('stock');
        
        $recentTransactions = Transaction::with(['customer', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('staff.dashboard', compact(
            'totalTransactions',
            'todayTransactions',
            'totalSales',
            'todaySales',
            'totalProducts',
            'recentTransactions'
        ));
    }
}
