@extends('adminlte::page')
@section('title', 'Orders')
@section('content_header')
<h1><i class="fas fa-shopping-cart"></i>Orders</h1>
@stop 
@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-1"></i>
        {{session('success')}}
    </div>
    @endif 
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">All Orders</h3>
            <div class="card-tools">
                <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>
                    New Order 
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Tables</th>
                         <th>Items</th>
                         <th>Total</th>
                         <th>Status</th>
                         <th>Payment</th>
                         <th>Time</th>
                         <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <span class="badge badge-secondary">
                                #ORD-{{str_pad($order->id, 3, '0', STR_PAD_LEFT)}}
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-chair mr-1"></i>
                            Table{{$order->table_number}}
                        </td>
                        <td>{{$order->orderItems->count()}} items</td>
                        <td>
                            <strong class="text-primary">
                                ${{number_format($order->total_amount, 2) }}
                            </strong>
                        </td>
                        <td>
                            <span class="badge
                            @if($order->status == 'pending') badge-danger
                             @elseif($order->status == 'prerparing') badge-warning
                              @elseif($order->status == 'ready') badge-info
                              @else 
                              badge-success
                              @endif">
                              {{ucfirst($order->status)}}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-success">
                                {{$order->payment_method ?? 'pending'}}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{$order->created_at->format('M d, h:i A')}}
                            </small>
                        </td>
                        <td class="text-center">
                            <a href="{{route ('orders.show', $order->id) }}"
                            class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View 
                        </a>
                        @if($order->status=='ready')
                        <form action="{{ route('orders.complete', $order->id) }}" method="POST"
                        style="display:inline">
                        @csrf 
                        @method('PATCH')
                        <button class="btn btn-success btn-sm"
                        onclick="return confirm('Mark as completed?')">
                        <i class="fas fa-checl"></i>Complet
                    </button>

                        </form>
                        @endif  
                        <form action="{{route('orders.destroy', $order->id) }}" method="POST"
                        style="display:inline">
                        @csrf 
                        @method('Delete')
                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Cancel this order?')">
                        <i class="fas fa-times"></i> Cancel
                    </button>

                        
                    </form>
                        </td>
                    </tr>
                    @empty 
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-shooping-cart fa-2x mb-2 d-block"></i>
                            No orders yet! Create one above.
                        </td>
                    </tr>
                    @endforelse 
                </tbody>

            </table>
        </div>
    </div>
</div>
@stop