<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::with(['supplier', 'inventory'])->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create', [
            'suppliers' => Supplier::select('id', 'name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|unique:products',
            'price'       => 'required|numeric|min:0',
            'category'    => 'nullable|string',
            'description' => 'nullable|string',
        ]);
        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        return Inertia::render('Products/Edit', [
            'product'   => $product->load('supplier'),
            'suppliers' => Supplier::select('id', 'name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'name'        => 'required|string|max:255',
            'sku'         => "required|string|unique:products,sku,{$product->id}",
            'price'       => 'required|numeric|min:0',
        ]);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    // Public API — referenced in your images
    public function publicApi()
    {
        $products = Product::with(['supplier', 'inventory'])
            ->latest()
            ->take(12)
            ->get(['id', 'name', 'sku', 'price', 'category', 'description', 'supplier_id']);

        return response()->json($products);
    }
}