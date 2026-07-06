@extends('adminlte::page')
@section('title', 'Add Tables')
@section('content_header')
<h1><i class="fas fa-plus mr-1"></i>Add Tables</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Table Details</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('tables.store') }}" method="POST">
                        @csrf 
                        <div class="form-group">
                        <label>Table Number</label>
                        <input type="text" name="table_number"
                        class="form-control" placeholder="e.g. 1, 2, A1, V1P1"  required>

                        </div>
                        <div class="form-group">
                        <label>Capacity (Number of Person)</label>
                        <input type="number" name="capacity"
                        class="form-control" placeholder="e.g. 4" min="1"  required>

                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Table
                        </button>
                        <a href="{{ route('tables.index') }}"
                        class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Cancel
                    </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop 