<?php

namespace App\Http\Controllers\Admin; // ← WAJIB: namespace ini!

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Price;
use App\Models\PriceCategory;

class PriceController extends Controller // ← Nama class harus sama dengan filename
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prices = Price::with('category')->latest()->paginate(20);
        return view('admin.prices.index', compact('prices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PriceCategory::all();
        return view('admin.prices.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:price_categories,id',
            'type' => 'required|in:pulsa,data,token,emoney',
            'nominal' => 'required|numeric|min:1000',
            'price' => 'required|numeric|min:1000',
            'status' => 'required|in:active,inactive',
        ]);
        
        // Ambil data kategori untuk disimpan
        $category = PriceCategory::find($validated['category_id']);
        $validated['category_name'] = $category->name;
        $validated['category_slug'] = $category->slug;
        
        Price::create($validated);
        
        return redirect()->route('admin.prices.index')->with('success', '✅ Harga berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Price $price)
    {
        return view('admin.prices.show', compact('price'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Price $price)
    {
        $categories = PriceCategory::all();
        return view('admin.prices.edit', compact('price', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Price $price)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:price_categories,id',
            'type' => 'required|in:pulsa,data,token,emoney',
            'nominal' => 'required|numeric|min:1000',
            'price' => 'required|numeric|min:1000',
            'status' => 'required|in:active,inactive',
        ]);
        
        $category = PriceCategory::find($validated['category_id']);
        $validated['category_name'] = $category->name;
        $validated['category_slug'] = $category->slug;
        
        $price->update($validated);
        
        return redirect()->route('admin.prices.index')->with('success', '✅ Harga berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Price $price)
    {
        $price->delete();
        return redirect()->route('admin.prices.index')->with('success', '🗑️ Harga berhasil dihapus!');
    }
}