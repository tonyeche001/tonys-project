@extends('adminlte::page')
@section('title', 'Edit Menu Item')
@section('content_header')
<h1><i class="fas fa-edit mr-2"></i>Edit Menu Item</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title">Edit Item Details</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route ('menu-items.update', $menuItem->id) }}"
                    method="POST">
                    @csrf 
                    @method('PUT') 
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control"required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                            {{ $menuItem->category_id==$category->id ? 'selected' : ''}}>
                            {{$category->icon}}
                            {{$category->name}}
                            </option>
                            @endforeach

                        </select>
                    </div>
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" name="name" class="form-control"
                        value="{{ $menuItem->name}}" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" row="3">
                            {{ $menuItem->description}}

                        </textarea>
                    </div>
                    <div class="form-group">
                        <label>Price ($)</label>
                        <input type="number" name="price" class="form-control"
                        value="{{$menuItem->price}}" step="0.01" min="0" required> 
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_available" class="form-control">
                            <option value="1"
                            {{ $menuItem->is_available ? 'selected' : ''}}>
                            Available 
                            </option>
                            <option value="0" 
                            {{!$menuItem->is_available ? 'selected' : ''}}>
                            Unavailable 
                            </option>

                        </select>

                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i>Update Item
                     </button>
                     <a href="{{ route ('menu-items.index') }}"
                     class="btn btn-secondary"> Cancel
                     <i class="fas fa-arrow-left mr-1"></i>
                    </a>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop 