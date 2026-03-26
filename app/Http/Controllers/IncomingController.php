<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockIncome;
use App\Models\Inventory;
use Illuminate\Http\Request;

class IncomingController extends Controller
{
    public function index()
    {
        $incomes = StockIncome::with('material')->latest()->take(10)->get();
        return view('pages.incoming-index', compact('incomes'));
    }

    public function external()
    {
        return view('pages.incoming-external');
    }

    public function racking()
    {
        return view('pages.racking-index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode' => 'required',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        $material = Material::where('item_code', $request->barcode)->first();

        if (!$material) {
            return back()->with('error', 'Material with barcode ' . $request->barcode . ' not found. Please register it first.');
        }

        StockIncome::create([
            'material_id' => $material->id,
            'barcode' => $request->barcode,
            'quantity' => $request->quantity,
            'batch_number' => $request->batch_number,
            'arrival_date' => now(),
        ]);

        // Update Inventory
        $inventory = Inventory::firstOrCreate(
            ['material_id' => $material->id],
            ['current_stock' => 0]
        );
        $inventory->increment('current_stock', $request->quantity);

        return back()->with('success', 'Stock added successfully for ' . $material->item_name);
    }
}
