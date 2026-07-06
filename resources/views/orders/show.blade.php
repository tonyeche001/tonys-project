@extends('adminlte::page')
@section('title', 'Order Details')
@section('content_header')
<h1><i class="fas fa-receipt mr-1"></i>Order Details</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">
                    Order #ORD={{str_pad($order->id, 3, '0', STR_PAD_LEFT)}}
                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Table:</strong>
                        Table {{$order->table->table_number}}
                    </p>
                    <p><strong>Status:</strong>
                    <span class="badge badge-primary">
                        {{ucfirst($order->status)}}
                    </span>
                </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Payment:</strong>
                       {{$order->payment_method}}
                </p>
                <p><strong>Time:</strong>
                {{$order->created_at->format('M d, Y h:I A') }}
            </p>
                    </div>
                </div>
                <table class="table table-bordered">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{ $item->menuItem->name}}</td>
                            <td>{{$item->price}}</td>
                            <td>{{$item->quantity}}</td>
                            <td>{{$item->subtotal}}</td>
                        </tr>
                        @endforeach 
                    </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right">
                                    <strong>Total:</strong>
                                </td>
                                <td>
                                    <strong class="text-primary">
                                        ${{number_format($order->total_amount, 2)}}
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    
                </table>
                <a href="{{route('orders.index') }}"
                class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Back 
            </a>
            </div>
        </div>
    </div>

    </div>
</div>
@stop 