@extends('adminlte::page')
@section('title', 'Kitchen')
@section('content_header')
<h1><i class="fas fa-utensils mr-2"></i>Kitchen Orders👩‍🍳</h1>
@stop 
@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success')}}
    </div>
    @endif 
    <div class="row">
        @forelse($pendingOrders as $order)
        <div class="col-md-4">
            <div class="card"
                {{ $order->status == 'pending' ? 'card-danger' : 'card-warning'}}">
                <div class="card-header">
                    <h3 class="card-title">Table {{ $order->table->table_number}}
                    <span class="badge
            {{ $order->status == 'pending' ? 'badge-danger' : 'badge-warning'}}">
            {{strtoupper($order->status)}}

        </span>
        </h3>

        </div>
        <div class="card-body">
            <ul class="list-group">
                @foreach($order->orderItems as $item)
                <li class="list-group-item">
                    <strong>{{ $item->menuItem->name}}</strong>
                    <span class="badge badge-primary float-right">
                        x{{ $item->quantity}}
                    </span>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="card-footer">
            <form action="{{ route('kitchen.update', $order->id) }}" method="POST">
                @csrf 
                @method("PATCH")
                @if($order->status == "pending")
                <button class="btn btn-warning btn-block"><i class="fas fa-chef"></i>
                    Start Preparing
                </button>
                @elseif($order->status == "preparing")
                <button class="btn btn-success btn-block">
                    <i class="fas fa-good"></i> Mark as Ready
                </button>
                @endif 
            </form>
        </div>
                
            </div>
        </div>
        @empty 
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4>No pending orders right now!</h4>
            </div>
        </div>
        @endforelse 
    </div>
</div>
@stop 