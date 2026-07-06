@extends('adminlte::page')

@section('title', 'New Order')

@section('content_header')
    <h1><i class="fas fa-plus mr-2"></i>New Order</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">

        {{-- Left Side - Menu Items --}}
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-hamburger mr-1"></i>
                        Select Items
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($menuItems as $item)
                        <div class="col-md-4 mb-2">
                            <div class="card card-outline card-primary"
                                 style="cursor:pointer"
                                 onclick="addToOrder(
                                     {{ $item->id }},
                                     '{{ $item->name }}',
                                     {{ $item->price }})">
                                <div class="card-body p-2 text-center">
                                    <h6 class="mb-0">{{ $item->name }}</h6>
                                    <small class="text-muted">
                                        {{ $item->category->icon }}
                                        {{ $item->category->name }}
                                    </small>
                                    <p class="text-primary font-weight-bold mb-0">
                                        ${{ number_format($item->price, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Side - Order Summary --}}
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-receipt mr-1"></i>
                        Order Summary
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}"
                          method="POST" id="orderForm">
                        @csrf

                        <div class="form-group">
                            <label>Select Table</label>
                            <select name="table_id"
                                    class="form-control" required>
                                <option value="">Choose Table</option>
                                @foreach($tables as $table)
                                <option value="{{ $table->id }}">
                                    Table {{ $table->table_number }}
                                    ({{ $table->capacity }} persons)
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Payment Method</label>
                            <select name="payment_method"
                                    class="form-control">
                                <option value="cash">💵 Cash</option>
                                <option value="card">💳 Card</option>
                                <option value="transfer">📱 Transfer</option>
                            </select>
                        </div>

                        <div id="orderItems">
                            <p class="text-muted text-center"
                               id="emptyMessage">
                                Click items to add them here
                            </p>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 class="text-primary" id="totalAmount">
                                $0.00
                            </h5>
                        </div>

                        <button type="submit"
                                class="btn btn-success btn-block mt-2"
                                id="placeOrderBtn" disabled>
                            <i class="fas fa-check mr-1"></i>
                            Place Order
                        </button>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@stop

@section('js')
<script>
    let orderItems = {};
    let total = 0;

    function addToOrder(id, name, price) {
        if (orderItems[id]) {
            orderItems[id].qty += 1;
        } else {
            orderItems[id] = { name, price, qty: 1 };
        }
        updateOrderSummary();
    }

    function removeItem(id) {
        delete orderItems[id];
        updateOrderSummary();
    }

    function updateQuantity(id, qty) {
        if (qty < 1) {
            removeItem(id);
            return;
        }
        orderItems[id].qty = parseInt(qty);
        updateOrderSummary();
    }

    function updateOrderSummary() {
        total = 0;
        let html = '';
        let itemCount = Object.keys(orderItems).length;

        for (let id in orderItems) {
            let item = orderItems[id];
            let subtotal = item.price * item.qty;
            total += subtotal;

            html += `
                <input type="hidden"
                       name="items[${id}][id]"
                       value="${id}">
                <div class="d-flex justify-content-between
                            align-items-center mb-2">
                    <div>
                        <strong>${item.name}</strong>
                        <br>
                        <small>$${item.price} each</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <input type="number"
                               name="items[${id}][qty]"
                               value="${item.qty}"
                               min="1"
                               class="form-control form-control-sm"
                               style="width:60px"
                               onchange="updateQuantity(${id}, this.value)">
                        <button type="button"
                                class="btn btn-danger btn-sm ml-1"
                                onclick="removeItem(${id})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <small class="text-primary">
                    Subtotal: $${subtotal.toFixed(2)}
                </small>
                <hr class="my-1">
            `;
        }

        document.getElementById('orderItems').innerHTML =
            html || '<p class="text-muted text-center">Click items to add them here</p>';
        document.getElementById('totalAmount').innerText =
            '$' + total.toFixed(2);
        document.getElementById('placeOrderBtn').disabled =
            itemCount === 0;
    }
</script>
@stop