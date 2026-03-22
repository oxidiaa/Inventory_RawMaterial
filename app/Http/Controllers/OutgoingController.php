<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockOutgoing;
use App\Models\Inventory;
use Illuminate\Http\Request;

class OutgoingController extends Controller
{
    public function index()
    {
        $outgoings = StockOutgoing::with('material')->latest()->take(10)->get();
        return view('pages.outgoing.index', compact('outgoings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $material = Material::where('item_code', $request->barcode)->first();

        if (!$material) {
            return back()->with('error', 'Material with barcode ' . $request->barcode . ' not found.');
        }

        // Check stock availability
        $inventory = Inventory::where('material_id', $material->id)->first();
        if (!$inventory || $inventory->current_stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock for ' . $material->item_name . '. Available: ' . ($inventory ? $inventory->current_stock : 0));
        }

        StockOutgoing::create([
            'material_id' => $material->id,
            'barcode' => $request->barcode,
            'quantity' => $request->quantity,
            'destination' => $request->destination,
            'release_date' => now(),
        ]);

        // Update Inventory
        $inventory->decrement('current_stock', $request->quantity);

        return back()->with('success', 'Stock release successfully for ' . $material->item_name);
    }
}
