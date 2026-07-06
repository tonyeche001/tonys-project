@extends('adminlte::page')
@section('title', 'Tables')
@section('content_header')
<h1><i class="fas fa-chair"></i>Tables</h1>
@stop 
@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

        </div>
        @endif 
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">All Tables</h3>
                <div class="card-tools">
                    <a href="{{route('tables.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add Tables
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover table-striped">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>#</th>
                             <th>Table Number</th>
                              <th>Capacity</th>
                               <th>Status</th>
                               <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tables as $table)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td><strong>Table {{$table->table_number}}</strong></td>
                            <td>
                                <i class="fas fa-users mr-1"></i>
                                {{$table->capacity}} persons 
                            </td>
                            <td>
                                <span class="badge 
                                @if($table->status == 'available') badge success 
                                @elseif($table->status == 'occupied') badge danger
                                @else badge-warning 
                                @endif">
                                {{ ucfirst($table->status)}}
                            </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tables.edit', $table->id)}}"
                                class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{route('tables.destroy', $table->id) }}"
                            method="POST" style="display:inline">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this table')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        </form>
                            </td>
                        </tr>
                        @empty 
                        <tr>
                            <td=colspan="5" class="text-center py-4">
                                <i class="fas fa-chair fa-2x mb-2 d-block"></i>
                                No tables yet! Add one above.
                            </td>
                        </tr>
                        @endforelse 
                    </tbody>
                </table>

            </div>

        </div>

</div>
@stop 