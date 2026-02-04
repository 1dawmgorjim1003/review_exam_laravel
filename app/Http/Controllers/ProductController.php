<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use PhpParser\Builder\Property;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::select('id','name','description','price','user_id')->get()->toArray();
        return view('products.index', [
            'h' => ['ID','Name','Description','Price','User ID', 'Actions'],
            'd' => $products,
            'o' => 'products'
        ]);
    }

    public function create()
    {
        return view('products.create', [
            'users' => User::all()->toArray(),
        ]);
    }

    public function store(Request $request)
    {
        // @dd($request->toArray());
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255|',
            'price' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id'
        ]);

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => $request->user_id,
        ]);

        return redirect()->route('products.index')->with('success', 'Product created');

    }

    public function show(Product $product)
    {
        //PODER MOSTRAR INFO DEL USUARIO PADRE
        $d = $product->load('user')->toArray();
        // @dd($d);
        return view('products.show', [
            'h' => ['ID', 'Name', 'Description', 'Price', 'User Owner' , 'Created At','Updated At'],
            'd' => $d,
        ]);
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product') + [
            'users' => User::all()->toArray(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255|',
            'price' => 'required|numeric|min:0',
            'user_id' => 'required|exists:users,id'
        ]);

        $product->update($data);
        
        return redirect()->route('products.index')->with('success', 'Product modified');
    }

    public function destroy(string $id)
    {
        Product::where('id',$id)->delete();
        
        return redirect()
        ->route('products.index')
        ->with('success', 'User deleted successfully');
    }
}
