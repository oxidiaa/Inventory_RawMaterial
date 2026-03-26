<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Inventory;
use App\Models\StockIncome;
use App\Models\StockOutgoing;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $totalItems = Material::count();
        $totalStock = Inventory::sum('current_stock');
        $lowStockItems = Inventory::whereHas('material', function($query) {
            $query->whereRaw('inventories.current_stock <= materials.min_stock');
        })->count();

        $recentIncomes = StockIncome::with('material')->latest()->take(5)->get();
        $recentOutgoings = StockOutgoing::with('material')->latest()->take(5)->get();

        return view('pages.dashboard', compact('totalItems', 'totalStock', 'lowStockItems', 'recentIncomes', 'recentOutgoings'));
    }

    public function control()
    {
        $inventories = Inventory::with('material')->get();
        return view('pages.inventory-control', compact('inventories'));
    }

    public function kmeans()
    {
        return view('pages.report-kmeans');
    }
}
