@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Create Product Type</h1>

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('product_types.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="name">Type Name:</label><br>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>

            <button type="submit">Save Product Type</button>
            <a href="{{ route('product_types.index') }}">Cancel</a>
        </form>
    </div>
@endsection