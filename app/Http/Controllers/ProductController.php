<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Supplier;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier')->get();
        $suppliers = Supplier::all();
        return view('product.index', compact('products', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('product.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'code_product' => 'required|string|max:20',
            'name_product' => 'required|string|max:150',
            'image_product'=> 'nullable|image|mim
            es:png,jpg|max:2048',
            'supplier_id'  => 'required|exists:suppliers,id',
            'stock'        => 'required|integer|min:0',
            'price'        => 'required|integer|min:0',
        ]);

        $data =$request->all();
        //Uplod Image
        if($request->hasFile('image_product'))
        {
            $data['image'] = $request->file('image_product')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Product berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $product   = Product::findOrFail($id);
        $suppliers = Supplier::all();
        return view('product.edit', compact('product', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'code_product' => 'required|string|max:20',
            'name_product' => 'required|string|max:150',
            'supplier_id'  => 'required|exists:suppliers,id',
            'stock'        => 'required|integer|min:0',
            'price'        => 'required|integer|min:0',
        ]);

    
        $product = Product::findOrFail($id);
        $product->update($validate);

        return redirect()->route('products.index')->with('success', 'Product berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product berhasil dihapus.');
    }

    public function show(string $id)
    {
    $product = Product::with('supplier')->findOrFail($id);
    return view('product.show', compact('product'));
    }

}