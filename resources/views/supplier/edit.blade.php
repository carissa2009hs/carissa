@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center" align-item-center-g-2>
            <div class="col">
                <h3>Form Edit Data Supplier</h3>
                <form action="{{ url('suppliers/' . $supplier->id) }}" method="POST">


                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="" class="form-label">Code PT</label>
                        <input type="text" name="code_pt" class="form-control" 
                               value="{{ old('code_pt', $supplier->code_pt) }}">
                        @error('code_pt')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Name PT</label>
                        <input type="text" name="name_pt" class="form-control" 
                               value="{{ old('name_pt', $supplier->name_pt) }}">
                        @error('name_pt')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" 
                               value="{{ old('email', $supplier->email) }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" 
                               value="{{ old('phone', $supplier->phone) }}">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <textarea name="address" class="form-control" cols="30" rows="10">{{ old('address', $supplier->address) }}</textarea>
                        @error('address')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
