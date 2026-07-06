<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index()
    {
        $pendingOrders = Order::with(['orderItems.menuItem', 'table'])
        ->where('status', 'pending')
        ->orWhere('status', 'preparing')
        ->latest()
        ->get();

        return view('Kitchen.index', compact('pendingOrders'));
    }
    public function updateStatus(Order $order)
    {
        if ($order->status == 'pending') {
            $order->update(['status' =>'preparing' ]);
        }
        elseif($order->status == 'preparing') {
            $order->update(['status' => 'ready']);
        }
        return back()->with('success', 'Order status updated!');
    }
}
