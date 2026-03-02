@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create Product</h1>

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="product_type_id">Product Type:</label><br>
                <select name="product_type_id" id="product_type_id" required style="width: 100%; padding: 8px; margin-top: 5px;">
                    <option value="">-- Select a Type --</option>
                    @foreach($product_types as $type)
                        <option value="{{ $type->id }}" {{ old('product_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="name">Name:</label><br>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="description">Description:</label><br>
                <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="price">Price:</label><br>
                <input type="number" name="price" id="price" step="0.01" value="{{ old('price') }}" required>
            </div>

            <button type="submit">Save Product</button>
            <a href="{{ route('products.index') }}">Cancel</a>
        </form>
    </div>
@endsection