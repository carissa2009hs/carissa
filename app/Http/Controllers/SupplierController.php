<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Supplier;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Supplier::all();
        return view('supplier.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'code_pt' => 'required|string|max:16',
            'name_pt' => 'required|string|max:150',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ],

    [
        'code_pt' => "Kode PT harus diisi",
    ]);

     Supplier::create($validate);

     return redirect()->route('suppliers.index')->with('success', 'Data Supplier Berhasil Ditambah');
    
    }
    


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.show', compact('supplier'));
    }


    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $validate = $request->validate([
                'code_pt' => 'required|string|max:16',
                'name_pt' => 'required|string|max:150',
                'email' => 'required',
                'phone' => 'required',
                'address' => 'required',
            ],
    
        [
            'code_pt' => "Kode PT harus diisi",
        ]);
    
         $supplier = Supplier::findorFail($id);
         $supplier->Update($validate);
         Supplier::create($validate);
         return redirect()->route('suppliers.index')->with('success', 'Data Supplier Berhasil Ditambah');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::findorFail($id);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Data Supplier Berhasil Di Hapus');
    }
}

    