@extends('adminlte::page')
@section('title', 'Categoties')
@section('content_header')
<h1><i class="fas fa-list mr-2"></i>Food Categories</h1>
@stop 
@section('content')
<div class="content-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success')}}
    </div>
    @endif 
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">All Categories</h3>
            <div class="card-tools">
                <a href="{{ route('categories.create') }}"
                class="btn btn-primary btn-sm">
            <i class="fas fa-plus mr-1"></i>
            Add Category 
        </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>#</th>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                         <td>{{ $category->icon}}</td>
                          <td><strong>{{ $category->name}}</strong></td>
                          <td>
                            <span class="badge
                                {{ $category->is_active
                            ? 'badge-success'
                            : 'badge-danger'}}">
                            {{$category->is_active ? 'Active' : 'Inactive'}}
                        </span>
                            
                          </td>
                          <td class="text-center">
                            <a href="{{route('categories.edit', $category->id) }}"
                           class="btn btn-warning btn-sm"> 
                           <i class="fas fa-rdit"></i>
                           Edit 
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}"
                         method="POST" style="display:inline">
                         @csrf 
                         @method('DELETE')
                         <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this category?')">
                            <i class="fas fa-trash"></i>
                            Delete
                         </button>
                        </form>
                          </td>
                    </tr>
                    @empty 
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-folder-open fa 2x mb-2 d-vlock"></i>
                            No categories yet! add one abive.
                        </td>
                    </tr>
                    @endforelse 
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop 