@extends('adminlte::page')
@section('title', 'Add Category')
@section('content_header')
<h1><i class="fas fa-plus mr-2"></i>Add New Category</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Category Details</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf 
                    <div class="form-group">
                        <label>Category Name </label>
                        <input type="text" name="name" class="form-control"
                        placeholder="e.g. African Food" required>
                    </div>
                     <div class="form-group">
                        <label>Icon (emoji)</label>
                        <input type="text" name="icon" class="form-control"
                        placeholder="e.g.🍚🥧🍽🍴" required>
                        <small class="text-muted">
                            use an emoji to represent this category
                        </small>
                    </div>
                    <div class="form-group">
                        <label>Category Type</label>
                        <select name="type" class="form-control">
                            <option value="african">🥘African Food</option>
                            <option value="fastfood">🍔Fast Food</option>
                            <option value="continental">🥣Continental Food</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Save Category
                    </button>
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>


                </form>
            </div>
        </div>

    </div>
</div>
</div>
@stop 
