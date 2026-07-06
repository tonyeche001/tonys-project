@extends('adminlte::page')
@section('title', 'Edit Category')
@section('content_header')
<h1><i class="fas fa-edit mr-2"></i>Edit Category</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Edit Category Details</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        <div class="form-group">
                            <label>Category Name</label>
                            <input type="text" name="name" class="form-control"
                            value="{{ $category->name }}" required>
                        </div>
                        <div class="form-group">
                            <label>Icon (emoji)</label>
                            <input type="text" name="icon" class="form-control"
                            value="{{ $category->icon }}" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="ia_active" class="form-control">
                                <option value="1"
                                {{ $category->is_active ? 'selected' : ''}}>
                                Active
                                </option>
                                <option value="0" 
                                {{ !$category->is_active ? 'selected' : ''}}>
                                Inactive
                                </option>
                            </select>
                        </div>
                        <button type="submit" class="btn brn-warning">
                            <i class="fas fa-save mr-1"></i>
                            Update Category
                        </button>
                        <a href="{{ route('categories.index') }}"
                        class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Cancel
                    </a>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop 