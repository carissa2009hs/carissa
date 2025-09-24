@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>Form Tambah Product</h4>

    <form action="{{ url('products') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Code Product</label>
            <input type="text" name="code_product" class="form-control" value="{{ old('code_product') }}">
            @error('code_product')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Name Product</label>
            <input type="text" name="name_product" class="form-control" value="{{ old('name_product') }}">
            @error('name_product')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-control">
                <option value="">Select One</option>
                @foreach ($suppliers as $item)
                    <option value="{{ $item->id }}" {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name_pt }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ old('stock') }}">
            @error('stock')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}">
            @error('price')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Uplod Image</label>
            <input type="file" class="form-control" id="image" name="image" value="{{ old('name_product') }}">
            @error('name_product')
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection