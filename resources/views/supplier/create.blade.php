@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center" align-item-center-g-2>
            <div class="col">
                <form action="{{ url('suppliers')}}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="" class="form-label">Code PT</label>
                        <input type="text" name="code_pt" class="form-control" placeholder=""value="{{ old('code_pt')}}"/>
                        @error('code_pt')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Name Product</label>
                        <input type="text" name="name_pt" class="form-control" placeholder=""value="{{ old('name_product')}}"/>
                        @error('name_product')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" placeholder=""value="{{ old('email')}}"/>
                        @error('email')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder=""value="{{ old('phone')}}"/>
                        @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Address</label>
                        <textarea name="address" class="form-control" id="" cols="30" rows="10">{{ old('address')}}</textarea>
                        @error('address')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>

                </form>
            </div>

        </div>
    </div>
    
@endsection