<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Table;

class DashboardController extends Controller
{
    public function index()
    {

        $totalOrders = Order::whereDate('created_at', today())->count();
        $totalMenuItems = MenuItem::count();
        $totalTables = Table::count();
        $pendingOrders = Order::where('status', 'pending')
        ->whereDate('created_at', today())
        ->count();
        $completedOrders = Order::where('status', 'completed')
         ->whereDate('created_at', today())
        ->count();
        $todayRevenue = Order::where('status', 'completed')
        ->whereDate('created_at', today())
        ->sum('total_amount');
        $totalCategories = Category::count();

        return view('dashboard', compact(
            'totalOrders',
            'totalCategories',
            'totalMenuItems',
            'totalTables',
            'pendingOrders',
            'completedOrders',
            'todayRevenue'
        ));

    }
    
}
