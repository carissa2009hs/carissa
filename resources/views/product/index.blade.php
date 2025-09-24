@extends('layouts.app')
@section('content')
<section class="product">
<div class="container">
    <div class="row justify-content-center">
        @if (session('status'))
        <div class="alert alert-succes">
        </div>
        @endif
        <div class="col-md-8">
            <h3>Data Product</h3>
            <div class="col">
                <a href="{{ route('products.create')}}" class="btn btn-primary m-2">Tambah Data</a>

            <div class="table-responsive">
             
                <table 
                    class="table table-striped table-hover table-borderless table-primary align-middle">
                        <thead class="table-light">
                            <caption>
                                Table name
                            </caption>
                            <tr>
                                <th>No</th>
                                <th>Image</th>
                                <th>Code Product</th>
                                <th>Name Product</th>
                                <th>Name Supplier</th>
                                <th>Stok</th>
                                <th>Price </th>
                                <th>Action</th>
                                
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @foreach ( $products as $item )
    
                            <tr>
                                <td scope="row">{{$loop->iteration}}</td>
                                <td><img src="{{asset('storage/'. $item->image)}}" alt=""></td>
                                <td>{{ $item->code_product }}</td>
                                <td>{{ $item->name_product }}</td>
                                <td>{{ $item->supplier->name_pt }}</td>
                                <td>{{ $item->stock }}</td>
                                <td>{{ $item->price }}</td>
                                <td>
                                    <a href="{{ route('products.edit', $item->id) }}" class="btn btn-md btn-warning">Edit</a>
                                    <a href="{{ route('products.show', $item->id) }}" class="btn btn-md btn-success">Detail</a>
                                    <form action="{{ route('products.destroy', $item->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Data Akan di Hapus?')" class="btn btn-md btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                                
                                </td>
                            </tr>
                            
        
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                 </div>
                 </div>
               </div>
                 

            </div>

</section>

    
@endsection
