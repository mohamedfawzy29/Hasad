<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Seed;
use App\Models\Member;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        $tools = Tool::with('inventoryItem')->get();
        $seeds = Seed::with('inventoryItem')->get();
        $members = Member::with('user')->get();

        return view('inventory.index', compact('tools', 'seeds', 'members'));
    }

    public function storeSeed(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Get first inventory or create a default one
            $inventory = \App\Models\Inventory::firstOrCreate(['id' => 1], ['name' => 'Main Inventory']);

            // 1. Create Inventory Item
            $item = \App\Models\InventoryItem::create([
                'inventory_id' => $inventory->id,
                'name' => $request->name,
                'quantity' => $request->quantity,
                'status' => 'available',
            ]);

            // 2. Create Seed link
            Seed::create([
                'item_id' => $item->id,
                'type' => $request->name,
                'price' => $request->price,
            ]);
        });

        return back()->with('success', 'New seeds added to inventory.');
    }

    public function updateSeed(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $item = \App\Models\InventoryItem::findOrFail($itemId);
        $seed = Seed::where('item_id', $itemId)->firstOrFail();

        DB::transaction(function () use ($request, $item, $seed) {
            $item->update(['quantity' => $request->quantity]);
            $seed->update(['price' => $request->price]);
        });

        return back()->with('success', 'Seed stock updated.');
    }

    public function storeTool(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'pricePerHour' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $inventory = \App\Models\Inventory::firstOrCreate(['id' => 1], ['name' => 'Main Inventory']);

            $item = \App\Models\InventoryItem::create([
                'inventory_id' => $inventory->id,
                'name' => $request->name,
                'quantity' => $request->quantity,
                'status' => 'available',
            ]);

            Tool::create([
                'item_id' => $item->id,
                'pricePerHour' => $request->pricePerHour,
            ]);
        });

        return back()->with('success', 'New tool added to inventory.');
    }

    public function destroySeed($itemId)
    {
        $item = \App\Models\InventoryItem::findOrFail($itemId);
        $item->delete(); 
        return back()->with('success', 'Seed removed from inventory.');
    }

    public function reportLowStock($itemId)
    {
        $item = \App\Models\InventoryItem::findOrFail($itemId);

        if ($item->quantity >= 10) {
            return back()->with('error', 'Item quantity is not low enough to report.');
        }

        DB::transaction(function () use ($item) {
            $report = \App\Models\Report::create([
                'sender_id' => auth()->id(),
                'type' => 'Inventory Restock Alert',
                'description' => "LOW STOCK ALERT: The item '{$item->name}' (ID: {$item->id}) has only {$item->quantity} units left. Please restock as soon as possible.",
                'date' => now(),
            ]);

            \App\Models\InventoryReport::create([
                'report_id' => $report->id,
                'transactionCount' => 0,
                'totalValue' => 0,
            ]);
        });

        return back()->with('success', 'Restock alert sent to admin.');
    }
}
