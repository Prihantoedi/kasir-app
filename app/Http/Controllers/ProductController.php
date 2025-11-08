<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query = Product::query();

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('bardcode', 'like', "%{$search}%");
        }

        $products = $query->orderBy('name')->paginate(10)->withQueryString();
        
        // Get stats for all products (not just paginated)
        $allProducts = Product::all();
        $totalProducts = $allProducts->count();
        $totalStock = $allProducts->sum('stock');
        $totalValue = $allProducts->sum(function($p) {
            return $p->price * $p->stock;
        });

        return view('products.index', compact('products', 'search', 'totalProducts', 'totalStock', 'totalValue'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'bardcode' => ['nullable', 'string', 'max:100', 'unique:products,bardcode'],
            'price'   => ['required', 'numeric', 'min:0'],
            'stock'   => ['required', 'integer', 'min:0'],
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    public function edit(Product $product)
    {
        //
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'bardcode' => ['nullable', 'string', 'max:100', 'unique:products,bardcode,' . $product->id],
            'price'   => ['required', 'numeric', 'min:0'],
            'stock'   => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
}
