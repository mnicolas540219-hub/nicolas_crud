<?php

namespace App\Http\Controllers;

use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    public function index()
    {
        $rices = Rice::all();
        return view('rice.index', compact('rices'));
    }

    public function create()
    {
        return view('rice.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_kg' => 'required|numeric|min:0.01',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        Rice::create($validated);

        return redirect()->route('rice.index')->with('success', 'Rice product added successfully!');
    }

    public function show(Rice $rice)
    {
        return view('rice.show', compact('rice'));
    }

    public function edit(Rice $rice)
    {
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, Rice $rice)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_per_kg' => 'required|numeric|min:0.01',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $rice->update($validated);

        return redirect()->route('rice.index')->with('success', 'Rice product updated successfully!');
    }

    public function destroy(Rice $rice)
    {
        $rice->delete();
        return redirect()->route('rice.index')->with('success', 'Rice product deleted successfully!');
    }
}
