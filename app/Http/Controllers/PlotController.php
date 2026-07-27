<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plot;
use Illuminate\Support\Facades\Log;

class PlotController extends Controller
{
    public function index(Request $request)
    {
        $query = Plot::query();

        // Optional filtering
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $plots = $query->get();

        return view('admin.plots.index', compact('plots'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'size' => 'required|numeric|min:0.1',
            'location' => 'required|string|unique:plots,location',
            'type' => 'required|string',
            'soilHealth' => 'required|string',
            'status' => 'required|string'
        ]);

        $plot = Plot::create($validated);
        
        Log::info("Plot created successfully", ['plot_id' => $plot->id]);

        return back()->with('success', 'Plot added successfully.');
    }

    public function update(Request $request, Plot $plot)
    {
        $validated = $request->validate([
            'size' => 'required|numeric|min:0.1',
            'location' => 'required|string|unique:plots,location,' . $plot->id,
            'status' => 'required|string',
            'type' => 'sometimes|string',
            'soilHealth' => 'sometimes|string'
        ]);

        $plot->update($validated);
        
        Log::info("Plot updated successfully", ['plot_id' => $plot->id]);

        return back()->with('success', 'Plot updated.');
    }

    public function destroy(Plot $plot)
    {
        // Check active leases
        $hasActiveLeases = $plot->plotLeases()->whereHas('leaseContract', function ($q) {
            $q->where('status', 'active');
        })->exists();

        if ($hasActiveLeases) {
            return back()->with('error', 'Cannot delete plot: has active leases.');
        }

        $plot->delete(); // Soft delete if enabled, otherwise hard delete
        
        Log::info("Plot deleted successfully", ['plot_id' => $plot->id]);

        return back()->with('success', 'Plot deleted.');
    }
}
