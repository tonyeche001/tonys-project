<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Table;
use App\Models\MenuItem;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['table', 'orderItems.menuItem'])
         ->whereDate('created_at', today())
        ->latest()
        ->get();
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        $menuItems = MenuItem::where('is_available', true)
        ->with('category')
        ->get();
        return view('orders.create', compact('tables', 'menuItems'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
             'items.*.qty' => 'required|integer|min:1',
        ]);
        $total = 0;
        foreach($request->items as $item) {
            $menuItem = MenuItem::find($item['id']);
            $total += $menuItem->price * $item['qty'];
        }
        $order = Order::create([
            'table_id' => $request->table_id,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'total_amount' => $total,
        ]);
        foreach ($request->items as $item) {
            $menuItem = MenuItem::find($item['id']);
            $quantity = $item['qty'];
            $subtotal = $menuItem->price * $quantity;

            $order->orderItems()->create([
                'menu_item_id' => $item['id'],
                'quantity' => $quantity,
                'price' => $menuItem->price,
                'subtotal' => $subtotal,
            ]);
        }
       
        Table::find($request->table_id)
        ->update(['status' => 'occupied']);
        return redirect()->route('orders.index')
        ->with('success', 'Order Placed successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['table', 'orderItems.menuItem']);

        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        Table::find($order->table_id)
        ->update(['status' => 'available']);
        $order->orderItems()->delete();
        $order->delete();
        return redirect()->route('orders.index')
        ->with('success', 'Order cancelled!');
    }
    public function complete(Order $order)
    {
        $order->update(['status' => 'completed']);
        Table::find($order->table_id)
        ->update(['status' => 'available']);

        return back()->with('success', 'Order Completed!');
    }
    public function salesHistory(Request $request)
    
    {
        $startDate = $request->start_date ?? today()->toDateString();
        $endDate = $request->end_date ?? today()->toDateString();
        if($endDate < $startDate) {
            $endDate = $startDate;
        }
        $completeOrders = Order::with(['table', 'orderItems.menuItem'])
        ->where('status', 'completed')
       ->whereDate('created_at', '>=', $startDate)
       ->whereDate('created_at', '<=', $endDate)
        ->latest()
        ->get();
        $totalRevenue = $completeOrders->sum('total_amount');
        $totalOrders = $completeOrders->count();

        $todayRevenue = Order::where('status', 'completed')
        ->whereDate('created_at', today())
        ->sum('total_amount');
        $todayOrders = Order::where('status', 'completed')
        ->whereDate('created_at', today())
        ->count();

        return view('sales.history', compact(
            'completeOrders',
            'totalRevenue',
            'totalOrders',
            'todayRevenue',
            'todayOrders',
            'startDate',
            'endDate'
        ));

    }
   
    
}
