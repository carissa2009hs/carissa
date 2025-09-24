@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="card-group">
            <div class="card">
                <img class="card-img-top" src="holder.js/100x180" alt="Card image cap"/>
                <div class="card-body">
                    <h4 class="card-title">{{ $supplier->name_pt }}</h4>
                    <p class="card-text fst-italic">{{ $supplier->email }}, {{ $supplier->phone }}</p>
                    <p class="card-text text-justify">{{ $supplier->address }}</p>
                </div> <!-- end card-body -->
            </div> <!-- end card -->
        </div> <!-- end card-group -->

        <div class="col-md-3">
            <a href="{{ url('/suppliers') }}" class="btn btn-md btn-primary">Back to home</a>
        </div>
    </div> <!-- end row -->
</div> <!-- end container -->
@endsection
