<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Transaction::sum('grand_total');
        $totalProducts = Product::sum('stock');
        $totalUsers = User::count();
        
        $recentProducts = Product::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('totalSales', 'totalProducts', 'totalUsers', 'recentProducts'));
    }
}
