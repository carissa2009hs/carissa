@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center" align-item-center-g-2>
            <div class="col">
                <h4>Form Edit Data Product</h4>

                {{-- Menampilkan eror validasi --}}
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $errors }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Code Product</label>
                        <input type="text" name="code_product" class="form-control" 
                               value="{{ old('code_product', $product->code_product) }}">
                        @error('code_product')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Name Product</label>
                        <input type="text" name="name_product" class="form-control" 
                               value="{{ old('name_product', $product->name_product) }}">
                        @error('name_product')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-control">
                            <option value="">Select One</option>
                            @foreach ($suppliers as $item)
                            <option value="{{ $item->id }}"
                            {{ old('supplier_id', $product->supplier_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->name_pt }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input type="text" name="stock" class="form-control" 
                               value="{{ old('stock', $product->stock) }}">
                        @error('stock')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="text" name="price" class="form-control" 
                               value="{{ old('price', $product->price) }}">
                        @error('price')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
