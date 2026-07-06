@extends('adminlte::page')
@section('title', 'Sales History')
@section('content_header')
<h1><i class="fas fa-history mr-2"></i>Sales History
<small class="text-muted">
    {{now()->format('F d,Y')}}
</small>
</h1>
@stop 
@section('content')
<div class="mb-3">
    <div class="card-body">
        <form method="GET" action="{{route ('orders.history') }}">
            <div class="row">
                <div class="col-md-4">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                    value="{{ $startDate }}">
                </div>
                <div class="col-md-4">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control"
                    value="{{ $endDate }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i>
                        Filter 
                    </button>
                </div>
                </div>
        </form>
    </div>
</div>
                @if($completeOrders->isEmpty())
                <div class="alert alert-warning text-center">
                    <i class="fas fa-info-circle"></i>
                    No sales found for the date range.
                </div>
                @else
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th>Order</th>
                                    <th>Table</th>
                                    <th>Item</th>
                                    <th>Payment</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($completeOrders as $order)
                                <tr>
                                    <td>{{$order->id}}</td>
                                    <td>{{$order->table->name}}</td>
                                    <td>
                                        @foreach($order->orderItems as $item)
                                        {{$item->menuItem->name}} x {{$item->quantity}}<br>
                                        @endforeach
                                    </td>
                                    <td>{{$order->payment_method}}</td>
                                    <td>${{number_format($order->total_amount, 2)}}</td>
                                    <td>{{$order->created_at->format('M d, Y')}}</td>
                                </tr>
                                @endforeach 
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                 
            
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($totalRevenue, 2)}}</h3>
                    <p>Total Revenue(All Time)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign">

                    </i>
                </div>
            </div>
        </div>
         <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalOrders}}</h3>
                    <p>Total Orders(All time)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle">

                    </i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>${{ number_format($todayRevenue, 2)}}</h3>
                    <p>Today Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day">

                    </i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $todayOrders}}</h3>
                    <p>Today Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart">

                    </i>
                </div>
            </div>
        </div>

    </div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-1"></i>
                All Completed Sales 
            </h3>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead="bg-primary text-white">
                <tr>
                    <th>#</th>
                    <th>Order ID</th>
                    <th>Table</th>
                    <th>Items</th>
                    <th>Payment</th>
                    <th>Total</th>
                    <th>Date & Time</th>
                    <th class="text-center">Action</th>
                </tr>
                </thead>
                <tbody>
                    @forelse($completeOrders as $order)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>
                            <span class="badge badge-success">
                                #ORD-{{str_pad($order->id, 3, '0', STR_PAD_LEFT)}}
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-chair mr-1"></i>
                            Table {{ $order->table_number}}
                        </td>
                        <td>
                            @foreach($order->orderItems as $item)
                            <small>
                                {{$item->menUItem->name}} x 
                                {{$item->quantity}}
                            </small><br>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge badge-info">
                                {{ucfirst($order->payment_method)}}
                            </span>
                        </td>
                        <td>
                            <strong class="text-success">
                                ${{number_format($order->total_amount, 2)}}
                            </strong>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{$order->created_at->format('M d, Y')}}
                                <br>
                                 {{$order->created_at->format('h:i A')}}
                            </small>
                        </td>
                        <td class="text-center">
                            <a href="{{route('orders.show',$order->id)}}"
                            class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View
                        </a>
                        </td>
                    </tr>
                    @empty 
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-history fa-2x mb-2 d-block"></i>
                            No completed sales yet!
                        </td>
                    </tr>
                    @endforelse 
                </tbody>
                @if($completeOrders->count() > 0)
                <tfoot class="bg-light">
                    <tr>
                        <td colspan="5" class="text-right">
                            <strong>Total Revenue:</strong>
                        </td>
                        <td>
                            <strong class="text-success">
                                ${{number_format($totalRevenue, 2)}}
                            </strong>
                        </td>
                        <td colspan="2">

                        </td>
                    </tr>
                </tfoot>
                @endif 
            </table>
        </div>
    </div>

</div>
@stop 