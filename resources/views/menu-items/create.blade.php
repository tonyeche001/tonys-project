@extends('adminlte::page')
@section('title', 'Add Menu Item')
@section('content_header')
<h1><i class="fas fa-plus"></i> Add New Menu Item</h1>
@stop 
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Menu Item Details</h3>
                </div>
                <div class="card-body">
                    <form Action="{{route('menu-items.store') }}" method="POST">
                        @csrf 
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id}}">
                                    {{$category->icon}}
                                    {{$category->name}}
                                </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="form-group">
                            <label>Item Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. jollof rice" required>

                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" row="3" placeholder="Describe this item...">

                            </textarea>
                        </div>
                        <div class="form-group">
                            <label>Price ($)</label>
                            <input type="number" name="price" class="form-control" placeholder="e.g. 15.99"
                            step="0.01" min="0" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>Save Item
                        </button>
                        <a href="{{ route('menu-items.index') }}"
                        class="btn brn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>Cancel
                    </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop 