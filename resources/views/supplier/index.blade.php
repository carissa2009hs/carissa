@extends('layouts.app')
@section('content')
<section class="supplier">
    <div class="container">
        <div class="row justify-content-center">
            <h3>Data Supplier</h3>
            <div class="col">
                <a href="{{ route('suppliers.create')}}" class="btn btn-primary m-2">Tambah Data</a>
                
                    <table 
                    class="table table-striped table-hover table-borderless table-primary align-middle">
                        <thead class="table-light">
                            <caption>
                                Data Supplier
                            </caption>
                            <tr>
                                <th>No</th>
                                <th>Code PT</th>
                                <th>Name PT</th>
                                <th>Email</th>
                                <th>Phone </th>
                                <th>Adress</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @foreach ( $suppliers as $item )
    
                            <tr class="table-primary">
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ $item->code_pt }}</td>
                                <td>{{ $item->name_pt }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->address }}</td>
                                <td>
                                    <a href="{{ route('suppliers.edit', $item->id) }}" class="btn btn-md btn-warning">Edit</a>
                                    <a href="{{ route('suppliers.show', $item->id) }}" class="btn btn-md btn-success">Detail</a>

                                    <form action="{{ route('suppliers.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Data Akan di Hapus?')" class="btn btn-md btn-danger">Delete</button>
                                    </form>
                                    
                                </td>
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
