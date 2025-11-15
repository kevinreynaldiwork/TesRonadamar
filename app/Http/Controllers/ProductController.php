<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Stock;


use Illuminate\Http\Request;

class ProductController extends Controller
{
        public function index()
    {
        $products = Product::with('stock')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ProductID' => 'required|unique:products',
            'Name' => 'required',
            'Ukuran' => 'required',
            'dus' => 'required|integer|min:0',
            'pcs' => 'required|integer|min:0',
        ]);

        $product = Product::create([
            'ProductID' => $request->ProductID,
            'Name' => $request->Name,
            'Ukuran' => $request->Ukuran,
            'Active' => 1
        ]);
        $dusValue = \App\Models\Uom::where('uomCode', 'dos')->value('qty');
        $pcsValue = \App\Models\Uom::where('uomCode', 'pcs')->value('qty');
        $totalStock = ($request->dus * $dusValue) + $request->pcs * $pcsValue;

        Stock::create([
            'ProductID' => $request->ProductID,
            'stock' => $totalStock
        ]);

        return redirect()->route('products.index')->with('success', 'Product added!');
    }

    public function edit($id)
    {
        
        $product = Product::with('stock')->findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'Name' => 'required',
            'Ukuran' => 'required',
            'dus' => 'required|integer|min:0',
            'pcs' => 'required|integer|min:0',
        ]);

        $product->update([
            'Name' => $request->Name,
            'Ukuran' => $request->Ukuran
        ]);
        $dusValue = \App\Models\Uom::where('uomCode', 'dos')->value('qty');
        $pcsValue = \App\Models\Uom::where('uomCode', 'pcs')->value('qty');
        $totalStock = ($request->dus * $dusValue) + $request->pcs * $pcsValue;
        Stock::where('ProductID', $product->ProductID)->update([
            'stock' => $totalStock
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        Stock::where('ProductID', $product->ProductID)->delete();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}
