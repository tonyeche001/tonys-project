@extends('adminlte::page')
@section('title', 'Edit Table')
@section('content_header')
<h1><i class="fas fa-edit mr-1"></i>Edit Table</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
        <div claass="card card-warning">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-table"></i>Edit Table</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('tables.update', $table->id) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    <div class="form-group">
                        <label>Table Numeber</label>
                        <input type="text" name="table_number" class="form-control"
                        value="{{$table->table_number}}" required>
                    </div>
                    <div class="form-group">
                        <label>Capacity</label>
                        <input type="text" name="capacity" class="form-control"
                        value="{{$table->capacity}}" min="1" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="available"
                            {{$table->status=='available' ? 'selected' : ''}}>
                            🟢Avaialable
                            </option>
                             <option value="occupied"
                            {{$table->status=='occupied' ? 'selected' : ''}}>
                            🔴Occupied
                            </option>
                             <option value="reserved"
                            {{$table->status=='reserved' ? 'selected' : ''}}>
                            🟡Reserved
                            </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i>Update Table 
                    </button>
                    <a href="{{route ('tables.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>Cancel
                    </a>

                </form>

            </div>
        </div>
    </div>
</div>
</div>
@stop 