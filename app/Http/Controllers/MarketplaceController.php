<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Seed;
use App\Models\Member;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarketplaceController extends Controller
{
    public function index()
    {
        $crops = Crop::all();
        return view('marketplace.admin.index', compact('crops'));
    }

    public function storeCrop(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'quality' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $marketplace = \App\Models\Marketplace::firstOrCreate([
            'manager_id' => auth()->user()->id
        ]);

        Crop::create([
            'marketplace_id' => $marketplace->id,
            'name' => $request->name,
            'quantity' => $request->quantity,
            'quality' => $request->quality,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Crop added to store successfully');
    }

    public function updateCrop(Request $request, Crop $crop)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'quality' => 'required|string',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $crop->update($request->only(['name', 'quantity', 'quality', 'price', 'description']));

        return back()->with('success', 'Crop updated successfully');
    }

    public function destroyCrop(Crop $crop)
    {
        $crop->delete();
        return back()->with('success', 'Crop deleted successfully');
    }
}
