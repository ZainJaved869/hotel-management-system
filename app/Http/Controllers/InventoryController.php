<?php
namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::with('supplier');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        $items = $query->latest()->paginate(15);
        return view('inventory.index', compact('items'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('inventory.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|unique:inventory_items',
            'category'      => 'nullable|string|max:100',
            'quantity'      => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit_price'    => 'required|numeric|min:0',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'description'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        InventoryItem::create($request->all());

        return redirect()->route('inventory.index')
            ->with('success', 'Item created successfully.');
    }

    public function show(InventoryItem $inventory)
    {
        $transactions = $inventory->transactions()->latest()->paginate(20);
        return view('inventory.show', compact('inventory', 'transactions'));
    }

    public function edit(InventoryItem $inventory)
    {
        $suppliers = Supplier::all();
        return view('inventory.edit', compact('inventory', 'suppliers'));
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'sku'           => 'required|string|unique:inventory_items,sku,' . $inventory->id,
            'category'      => 'nullable|string|max:100',
            'quantity'      => 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'unit_price'    => 'required|numeric|min:0',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'description'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $inventory->update($request->all());

        return redirect()->route('inventory.index')
            ->with('success', 'Item updated successfully.');
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')
            ->with('success', 'Item deleted.');
    }

    // Stock adjustment (add/remove)
    public function adjustStock(Request $request, InventoryItem $inventory)
    {
        $validator = Validator::make($request->all(), [
            'type'     => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'reason'   => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            if ($request->type === 'in') {
                $inventory->addStock($request->quantity, $request->reason);
            } else {
                $inventory->removeStock($request->quantity, $request->reason);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('inventory.show', $inventory)
            ->with('success', 'Stock updated successfully.');
    }

    // Low stock alert
    public function lowStock()
    {
        $items = InventoryItem::whereColumn('quantity', '<=', 'reorder_level')->get();
        return view('inventory.low-stock', compact('items'));
    }
}