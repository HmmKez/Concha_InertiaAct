<?php
namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Inventories/Index', [
            'inventories' => Inventory::with('product.supplier')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventories/Create', [
            'products' => Product::doesntHave('inventory')->select('id', 'name', 'sku')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'    => 'required|exists:products,id|unique:inventories,product_id',
            'quantity'      => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'location'      => 'nullable|string',
        ]);
        Inventory::create($request->all());
        return redirect()->route('inventories.index')->with('success', 'Inventory created.');
    }

    public function edit(Inventory $inventory)
    {
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory->load('product'),
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity'      => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'location'      => 'nullable|string',
        ]);
        $inventory->update($request->all());
        return redirect()->route('inventories.index')->with('success', 'Inventory updated.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Inventory record deleted.');
    }
}