<?php

namespace App\Http\Controllers;

use App\Models\ProductType;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product_types = ProductType::all();
        return view('product_types.index', compact('product_types'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        ProductType::create($validated);
        return redirect()->route('product_types.index')->with('success');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductType $productType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product_type = ProductType::findOrFail($id);
        return view('product_types.edit', compact('product_type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $product_type = ProductType::findOrFail($id);
        $product_type->update($validated);

        return redirect()->route('product_types.index').with('success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product_type = ProductType::findOrFail($id);
        $product_type->delete();

        return redirect()->route('product_types.index').with('success');
    }
}
