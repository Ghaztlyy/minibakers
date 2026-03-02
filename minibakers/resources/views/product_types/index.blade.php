@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Product Types</h1>
        
        <a href="{{ route('product_types.create') }}" class="button-link">Create New Product Type</a>

        @if (session('success'))
            <div class="alert alert-success" style="margin-top: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px; width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($product_types as $type)
                    <tr>
                        <td>{{ $type->id }}</td>
                        <td>{{ $type->name }}</td>
                        <td>
                            <a href="{{ route('product_types.edit', $type) }}">Edit</a>
                            
                            <form action="{{ route('product_types.destroy', $type) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this product type? This might affect attached products.')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No product types found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection