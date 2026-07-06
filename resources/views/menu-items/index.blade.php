@extends('adminlte::page')
@section('title','Menu Items')
@section('content_header')
<h1><i class="fas fa-hamburger mr-2"></i>Menu Items</h1>
@stop 
@section('content')
<div class="container-fluid">
    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success')}}
    </div>
    @endif 
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">All Menu Items</h3>
            <div class="card-tools">
                <a href="{{ route('menu-items.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Add Menu Item
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped">
                <thead class="bg-primary text-white">
                    <tr>
                    <th>#</th>
                     <th>Name</th>
                      <th>Category</th>
                       <th>Price</th>
                        <th>Status</th>
                         <th class="text-center">Actions</th>
                    </tr>
                 </thead>
                 <tbody>
                    @forelse($menuItem as $item)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td><strong>{{ $item->name}}</strong>
                        <br>
                        <small class="text-muted">
                            {{$item->description}}
                        </small>
                        </td>
                        <td>
                            {{$item->category->icon}}
                            {{$item->category->name}}
                        </td>
                        <td>
                            <span class="text-primary font-weight-bold">
                                ${{number_format($item->price, 2) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge
                                {{$item->is_available ? 'badge-success'
                            : 'badge-danger'}}"> 
                            {{ $item->is_available ? 'Available'
                              : 'Unavailable' }}
                            </span>

                        </td>
                        <td class="text-center">
                            <a href="{{ route('menu-items.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>Edit 
                        </a>
                        <form action="{{route('menu-items.destroy',$item->id) }}"
                        method="POST" style="display:inline">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Delete this item')">
                        <i class="fas fa-trash"></i>Delete
                    </button>
                    </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-hamburger fa-2x mb-2 d-block"></i>
                            No menu item yet! Add one above.
                        </td>
                    </tr>
                    @endforelse 
                 </tbody>

            </table>
        </div>
    </div>
</div>
@stop 