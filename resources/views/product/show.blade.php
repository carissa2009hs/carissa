@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="card-group">
            <div class="card">
                <img class="card-img-top" src="holder.js/100x180" alt="Card image cap"/>
                <div class="card-body">
                    <h4 class="card-title">{{ $product->name_product }}</h4>
                    <p class="card-text">{{ $product->supplier->name_pt }}, {{ $product->stock }}</p>
                    <p class="card-text">{{ $product->stock }}, Rp.{{number_formal($product->price, 0,'','',)}}</p>
                </div> 
            </div> 
        </div> 

        <div class="col-md-3">
            <a href="{{ url('/products') }}" class="btn btn-md btn-primary">Back to home</a>
        </div>
    </div> 
</div> 
@endsection
