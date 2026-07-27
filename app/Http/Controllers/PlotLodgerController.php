<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plot;
use App\Models\Request as UserRequest;
use Illuminate\Support\Facades\Auth;
use App\Services\MarketplaceService;
use App\Models\Seed;
use App\Models\Harvest;

class PlotLodgerController extends Controller
{
    public function browsePlots()
    {
        // Fetch all available plots
        $plots = Plot::where('status', 'available')->get();
        return view('plotlodger.plots.index', compact('plots'));
    }

    public function myPlots()
    {
        $leases = \App\Models\PlotLease::with(['plot', 'leaseContract'])
            ->where('member_id', Auth::id())
            ->whereHas('leaseContract', function($query) {
                $query->where('status', 'active');
            })
            ->get();

        $plots = $leases->pluck('plot');
        
        return view('plotlodger.my-plots.index', compact('plots'));
    }

    public function myLeases()
    {
        $plotLeases = \App\Models\PlotLease::with(['plot', 'leaseContract'])
            ->where('member_id', Auth::id())
            ->whereHas('leaseContract', function($query) {
                $query->whereIn('status', ['pending', 'active']);
            })
            ->get();

        $toolLeases = \App\Models\ToolLease::with(['tool.inventoryItem', 'leaseContract'])
            ->where('member_id', Auth::id())
            ->whereHas('leaseContract', function($query) {
                $query->whereIn('status', ['pending', 'active']);
            })
            ->get();

        return view('plotlodger.leases.index', compact('plotLeases', 'toolLeases'));
    }

    public function signLease($contractId)
    {
        $contract = \App\Models\LeaseContract::findOrFail($contractId);
        
        $plotLease = \App\Models\PlotLease::where('contract_id', $contract->id)
            ->where('member_id', Auth::id())
            ->first();

        if ($plotLease) {
            $contract->update(['status' => 'active']);
            $plotLease->plot->update(['status' => 'occupied']);

            // Create Automatic Invoice
            $plot = $plotLease->plot;
            $rentAmount = $plot->size * 5; // Example: $5 per m2

            \App\Models\Invoice::create([
                'member_id' => Auth::id(),
                'amount' => $rentAmount,
                'status' => 'unpaid',
                'purchaseType' => 'Plot Rent',
            ]);

            return redirect()->route('plotlodger.invoices.index')->with('success', 'Lease signed successfully! An invoice has been generated for your plot rent.');
        }

        $toolLease = \App\Models\ToolLease::with('tool.inventoryItem')->where('contract_id', $contract->id)
            ->where('member_id', Auth::id())
            ->first();

        if ($toolLease) {
            $contract->update(['status' => 'active']);
            
            // Calculate hours from contract
            $hours = $this->calculateLeaseHours($contract);
            
            $depositAmount = $hours * $toolLease->tool->pricePerHour;

            \App\Models\Invoice::create([
                'member_id' => Auth::id(),
                'amount' => $depositAmount,
                'status' => 'unpaid',
                'purchaseType' => 'tool_deposit'
            ]);

            $toolItem = $toolLease->tool->inventoryItem;
            $toolItem->decrement('quantity', 1);
            if ($toolItem->quantity === 0) {
                $toolItem->update(['status' => 'borrowed']);
            }

            return redirect()->route('plotlodger.invoices.index')->with('success', 'Tool lease signed! An invoice has been generated for your tool rental.');
        }

        abort(404, 'Lease not found');
    }

    public function declineLease($contractId)
    {
        $contract = \App\Models\LeaseContract::findOrFail($contractId);
        
        $plotLease = \App\Models\PlotLease::where('contract_id', $contract->id)
            ->where('member_id', Auth::id())
            ->first();

        if ($plotLease) {
            $contract->update(['status' => 'cancelled']);
            $plotLease->plot->update(['status' => 'available']);
            return back()->with('success', 'Lease declined. The plot is now available for others.');
        }

        $toolLease = \App\Models\ToolLease::where('contract_id', $contract->id)
            ->where('member_id', Auth::id())
            ->first();

        if ($toolLease) {
            $contract->update(['status' => 'cancelled']);
            return back()->with('success', 'Tool lease declined.');
        }

        abort(404, 'Lease not found');
    }

    public function requestTermination($contractId)
    {
        $plotLease = \App\Models\PlotLease::where('contract_id', $contractId)
            ->where('member_id', Auth::id())
            ->firstOrFail();

        // Create a termination request
        \App\Models\Request::create([
            'user_id' => Auth::id(),
            'type' => 'Terminate Lease',
            'status' => 'pending',
            'description' => "Request to terminate lease for Plot ID: {$plotLease->plot_id} (Contract: #{$plotLease->contract_id})",
            'date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Termination request sent to the admin for review.');
    }

    public function requestRent(Request $request)
    {
        $request->validate([
            'plot_id' => 'required|exists:plots,id',
        ]);

        $plot = Plot::findOrFail($request->plot_id);

        // Check if user already has a pending request for this plot
        $exists = UserRequest::where('user_id', Auth::id())
            ->where('description', 'LIKE', "%Plot ID: {$plot->id}%")
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending request for this plot.');
        }

        // Create the request
        UserRequest::create([
            'user_id' => Auth::id(),
            'type' => 'Plot Rent',
            'status' => 'pending',
            'description' => "Request to rent Plot ID: {$plot->id} (Size: {$plot->size})",
            'date' => now()->toDateString(),
        ]);

        return back()->with('success', "Your request to rent Plot #{$plot->id} has been sent to the admin.");
    }

    public function managePlanting($plotId)
    {
        // Ensure the plot is actually rented by this user
        $isRented = \App\Models\PlotLease::where('plot_id', $plotId)
            ->where('member_id', Auth::id())
            ->whereHas('leaseContract', function($query) {
                $query->where('status', 'active');
            })
            ->exists();

        if (!$isRented) {
            return redirect()->route('plotlodger.my-plots.index')->with('error', 'You do not have access to manage this plot.');
        }

        $plot = Plot::findOrFail($plotId);
        // Fetch inventory items that are seeds and have quantity > 0
        $seeds = \App\Models\InventoryItem::whereHas('seed')
            ->where('quantity', '>', 0)
            ->get();

        $plantingActivities = \App\Models\Request::where('user_id', Auth::id())
            ->where('type', 'Planting Request')
            ->where('description', 'LIKE', '%Plot #' . $plotId . '%')
            ->latest()
            ->get();

        return view('plotlodger.my-plots.manage', compact('plot', 'seeds', 'plantingActivities'));
    }

    public function startPlanting(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:requests,id',
        ]);

        $userRequest = UserRequest::where('id', $request->request_id)
            ->where('user_id', Auth::id())
            ->where('type', 'Planting Request')
            ->where('status', 'approved')
            ->firstOrFail();

        $userRequest->update(['status' => 'completed']);

        return back()->with('success', 'You have successfully started planting! Your seeds are now growing.');
    }

    public function finishPlanting(Request $request)
    {
        $request->validate([
            'request_id' => 'required|exists:requests,id',
        ]);

        $userRequest = UserRequest::where('id', $request->request_id)
            ->where('user_id', Auth::id())
            ->where('type', 'Planting Request')
            ->where('status', 'completed')
            ->firstOrFail();

        // Extract quantity and name from the request description
        // Format: "Order #...: Purchased and requested to plant {quantity} units of {name} in Plot #..."
        preg_match('/plant (\d+) units of (.*?) in Plot #/', $userRequest->description, $matches);
        $quantity = isset($matches[1]) ? (int)$matches[1] : 1;
        $name = isset($matches[2]) ? $matches[2] : 'Harvested Crop';
        
        // Clean name: remove "seed" or "seeds" to transform "Wheat Seed" into "Wheat"
        $cleanName = trim(preg_replace('/\bseeds?\b/i', '', $name));
        
        // Let's assume some yield factor
        $yieldQuantity = $quantity * rand(2, 5);

        // Add to harvests instead of marketplace
        \App\Models\Harvest::create([
            'member_id' => Auth::id(),
            'name' => $cleanName,
            'quantity' => $yieldQuantity,
            'quality' => 'Excellent',
        ]);

        // Update the request status
        $userRequest->update(['status' => 'harvested']);

        return back()->with('success', "Harvesting complete! The seeds grew into $yieldQuantity units of $cleanName and are now stored in your Harvests.");
    }

    public function myHarvests()
    {
        $harvests = \App\Models\Harvest::where('member_id', Auth::id())->where('quantity', '>', 0)->get();
        return view('plotlodger.harvests.index', compact('harvests'));
    }

    public function sellHarvest(Request $request, Harvest $harvest, MarketplaceService $marketplaceService)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $harvest->quantity,
            'price' => 'required|numeric|min:0.01',
        ]);

        try {
            $marketplaceService->sellHarvest(Auth::user(), $harvest, $request->quantity, $request->price);
            return back()->with('success', 'Harvest successfully sold to the marketplace! The amount has been added to your wallet balance.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function buySeeds(Request $request, MarketplaceService $marketplaceService)
    {
        $request->validate([
            'seed_id' => 'required|exists:seeds,item_id',
            'quantity' => 'required|integer|min:1',
            'plot_id' => 'required|exists:plots,id',
        ]);

        $seed = Seed::with('inventoryItem')->findOrFail($request->seed_id);

        try {
            $marketplaceService->purchaseSeeds(Auth::user(), $seed, $request->quantity, $request->plot_id);
            return back()->with('success', "Seeds purchased successfully and planting request submitted!");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function requestInspection(Request $request)
    {
        $request->validate([
            'plot_id' => 'required|exists:plots,id',
            'description' => 'required|string|min:10|max:1000',
        ]);

        $user = Auth::user();

        \App\Models\Request::create([
            'user_id' => $user->id,
            'type' => 'Plot Inspection Request',
            'status' => 'pending',
            'description' => $request->description . " (Plot ID: {$request->plot_id})",
            'date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Inspection request submitted! The Agricultural Engineer will review your plot soon.');
    }

    public function browseTools()
    {
        $tools = \App\Models\Tool::with('inventoryItem')->whereHas('inventoryItem', function ($q) {
            $q->where('status', 'available')->orWhere('status', 'Available');
        })->get();
        return view('plotlodger.tools.index', compact('tools'));
    }

    public function requestTool(Request $request)
    {
        $tool = \App\Models\Tool::with('inventoryItem')->where('item_id', $request->tool_id)->firstOrFail();

        $request->validate([
            'tool_id' => 'required|exists:tools,item_id',
            'hours' => 'required|integer|min:1|max:72',
            'quantity' => 'required|integer|min:1|max:' . $tool->inventoryItem->quantity,
        ]);

        \App\Models\Request::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'type' => 'Borrow Tool',
            'status' => 'pending',
            'description' => "Requested to borrow {$request->quantity} unit(s) of {$tool->inventoryItem->name} (Tool ID: {$tool->item_id}) for {$request->hours} hours.",
            'date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Borrow request submitted successfully! The Inventory Manager will review it.');
    }

    /**
     * Calculates the duration of a lease contract in hours.
     */
    private function calculateLeaseHours($contract): int
    {
        $hours = \Carbon\Carbon::parse($contract->startDate)->diffInHours(\Carbon\Carbon::parse($contract->endDate));
        return $hours == 0 ? 1 : $hours;
    }
}
