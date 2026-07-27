<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as UserRequest;
use Illuminate\Support\Facades\Log;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $query = UserRequest::with('user');
        
        // Admin only sees requests that belong to their domain
        $query->whereIn('status', ['pending', 'submitted'])
              ->whereIn('type', ['Plot Rent', 'Terminate Lease']);

        $requests = $query->get();

        Log::info("Loaded " . $requests->count() . " pending requests");

        return view('admin.requests.index', compact('requests'));
    }

    public function show($id)
    {
        $userRequest = UserRequest::with('user')->findOrFail($id);
        return view('admin.requests.show', compact('userRequest'));
    }

    public function approve($id)
    {
        $userRequest = UserRequest::findOrFail($id);

        if ($userRequest->type === 'Plot Rent') {
            // ... existing logic for Plot Rent ...
            preg_match('/Plot ID: (\d+)/', $userRequest->description, $matches);
            $plotId = $matches[1] ?? null;

            if ($plotId) {
                $plot = \App\Models\Plot::findOrFail($plotId);

                // 1. Create Lease Contract (Status: pending until signed by lodger)
                $contract = \App\Models\LeaseContract::create([
                    'issueDate' => now()->toDateString(),
                    'startDate' => now()->toDateString(),
                    'endDate' => now()->addYear()->toDateString(), // 1 year lease
                    'status' => 'pending',
                ]);

                // 2. Create Plot Lease
                \App\Models\PlotLease::create([
                    'contract_id' => $contract->id,
                    'plot_id' => $plot->id,
                    'member_id' => $userRequest->user_id,
                    'admin_id' => auth()->id() ?? 1,
                ]);

                // 3. Update Plot Status to 'reserved' (not yet occupied)
                $plot->update(['status' => 'reserved']);
            }
        } elseif ($userRequest->type === 'Terminate Lease') {
            // Handle termination
            preg_match('/Contract: #(\d+)/', $userRequest->description, $matches);
            $contractId = $matches[1] ?? null;

            if ($contractId) {
                $contract = \App\Models\LeaseContract::findOrFail($contractId);
                $contract->update(['status' => 'cancelled']);
                
                // Keep the record, just free the plot
                $plotLease = \App\Models\PlotLease::where('contract_id', $contractId)->first();
                if ($plotLease) {
                    $plotLease->plot->update(['status' => 'available']);
                }
            }
        }

        $userRequest->update(['status' => 'approved']);

        return redirect()->route('admin.requests.index')->with('success', 'Lease offer sent to the member for signature.');
    }

    public function reject($id)
    {
        $userRequest = UserRequest::findOrFail($id);
        $userRequest->update(['status' => 'rejected']);

        return redirect()->route('admin.requests.index')->with('success', 'Request rejected.');
    }
}
