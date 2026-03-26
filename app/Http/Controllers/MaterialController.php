<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::all();
        return view('pages.material-index', compact('materials'));
    }

    public function create()
    {
        return view('pages.material-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_code' => 'required|unique:materials',
            'item_name' => 'required',
            'unit' => 'required',
            'min_stock' => 'required|numeric'
        ]);

        Material::create($request->all());

        return redirect()->route('materials.index')->with('success', 'Material registered successfully');
    }
}
