<div>
    <div class="row">
        <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hamburger mr-1"></i> Select Items
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($menuItems as $item)
                    <div class="col-md-4 mb-2">
                        <div class="card card-outline card-primary" style="cursor:pointer"
                        wire:click="addItem({{$item->id}})">
                        <div class="card-body p-2 text-center">
                            <h6 class="mb-0">{{$item->item}}</h6>
                            <small class="text-muted">
                                {{$item->category->icon}}
                                {{$item->category->name}}
                            </small>
                            <p class="text-primary font-weight-bold mb-0">
                                ${{number_format($item->price, 2)}}
                            </p>
                        </div>

                        </div>
                    </div>
                    @endforeach 
                </div>
            </div>
        </div>

        </div>
        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-reciept mr-1"></i>
                        Order Summary
                    </h3>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Select Table</label>
                        <select wire:model="selectedTable" class="form-control">
                            <option value="">Choose Table</option>
                            @foreach($tables as $table)
                            <option value="{{$table->id}}">
                                Table {{$table->table_number}}
                                ({{$table->capacity}} persons)
                            </option>
                            @endforeach 

                        </select>
                    </div>
                    <div>
                        @if(count($orderItems) == 0)
                        <p class="text-muted text-center">
                            Click Items to add them here
                        </p>
                        @else 
                        @foreach($orderItems as $id=>$item)
                        <div class="d-flex justify-content-betweem align-items-center mb-2">
                            <div>
                                <strong>{{$item['name']}}</strong>
                                <br>
                                <small>
                                    ${{$item['price'] }} each
                                </small>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="number" value="{{$item['qty'] }}" min="1"
                                class="form-control form-control-sm" style="width:60px"
                                wire:change="updateQty( {{$id}},
                                $event.target.value)">
                                <button type="button" class="btn btn-danger btn-sm ml-1">
                                    wire:click="removeItem(
                                        {{$id}})">
                                        <i class="fas fa-times">

                                        </i>
                                </button>
                            </div>
                        </div>
                        <small class="text-primary">
                            Subtotal: ${{number_format($item['price'] * $item['qty'], 2) }}
                        </small>
                        <hr class="my-1">
                        @endforeach
                        @endif
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total:</h5>
                        <h5 class="text-primary">
                            ${{number_format($total, 2)}}
                        </h5>
                    </div>
                    <button wire:click="placeOrder" class="btn btn-success btn-block mt-2"
                    {{count($orderItems)== 0 ? 'disabled' : ''}}>
                    <i class="fas fa-check mr-1"></i>
                    Place Order 
                </button>
                </div>
            </div>
        </div>
    </div>
</div>