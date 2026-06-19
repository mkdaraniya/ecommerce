<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $vendorId = auth()->user()->vendor->id;
        $inventory = Inventory::where('vendor_id', $vendorId)
            ->with(['product', 'variant'])
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('vendor.inventory.index', compact('inventory'));
    }

    public function update(Request $request, $id)
    {
        $inventory = Inventory::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'warehouse_location' => 'nullable|string|max:255',
            'shelf_location' => 'nullable|string|max:255',
        ]);

        $beforeQty = $inventory->quantity;
        $inventory->update($request->all());

        if ($beforeQty != $request->quantity) {
            InventoryMovement::create([
                'inventory_id' => $inventory->id,
                'product_id' => $inventory->product_id,
                'variant_id' => $inventory->variant_id,
                'type' => $request->quantity > $beforeQty ? 'incoming' : 'outgoing',
                'quantity' => abs($request->quantity - $beforeQty),
                'before_quantity' => $beforeQty,
                'after_quantity' => $request->quantity,
                'reference_type' => 'manual',
                'notes' => $request->notes ?? 'Manual adjustment',
                'created_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Inventory updated successfully');
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'inventory' => 'required|array',
            'inventory.*.id' => 'required|exists:inventory,id',
            'inventory.*.quantity' => 'required|integer|min:0',
        ]);

        foreach ($request->inventory as $item) {
            $inventory = Inventory::where('vendor_id', auth()->user()->vendor->id)
                ->findOrFail($item['id']);
            $inventory->update(['quantity' => $item['quantity']]);
        }

        return back()->with('success', 'Inventory updated in bulk');
    }
}
