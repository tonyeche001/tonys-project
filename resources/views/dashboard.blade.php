@extends('adminlte::page')
@section('title', "Tony's Eatery")
@section('content_header')
<h1><i class="fas fa-utensils mr-2"></i>
Welcome to Tony's Eatery!
</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $totalOrders }}</h3>
                    <p>Total Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="{{ route('orders.index') }}" class="small-box-footers">
                    View orders <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $pendingOrders }}</h3>
                    <p>Pending Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('orders.index') }}" class="small-box-footers">
                    View Pending <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>${{ number_format($todayRevenue, 2) }}</h3>
                    <p>Today's Revenue</p>
                </div>
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <a href="#" class="small-box-footers">
                    View Report <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalTables }}</h3>
                    <p>Total Tables</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chair"></i>
                </div>
                <a href="{{ route('tables.index') }}" class="small-box-footers">
                    View Tables <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>
     
    <div class="col-lg-3 col-md-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalMenuItems }}</h3>
                    <p> Menu Items</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hamburger"></i>
                </div>
                <a href="{{ route('menu-items.index') }}" class="small-box-footers">
                    View Menu <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $totalCategories }}</h3>
                    <p>Categories</p>
                </div>
                <div class="icon">
                    <i class="fas fa-list"></i>
                </div>
                <a href="{{ route('categories.index') }}" class="small-box-footers">
                    View Categories <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $completedOrders }}</h3>
                    <p>Completed Orders</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('orders.index') }}" class="small-box-footers">
                    View Completed <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
</div>
@stop 