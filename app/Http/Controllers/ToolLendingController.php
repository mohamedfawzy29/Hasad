<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as BorrowRequest;
use App\Models\Tool;
use App\Models\ToolLease;
use App\Models\LeaseContract;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ToolLendingController extends Controller
{
    public function pendingRequests()
    {
        // Fetch approved borrow requests
        $requests = BorrowRequest::with(['user', 'user.member'])
            ->where('status', 'pending')
            ->where('type', 'Borrow Tool')
            ->get();

        return view('inventory.tools.lend', compact('requests'));
    }

    public function lend(Request $request, BorrowRequest $borrowRequest)
    {
        // Validate request is still valid
        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'Request invalid or tool already lent');
        }

        // Parse tool ID, quantity, and hours from the description
        // Format: "Requested to borrow {quantity} unit(s) of {name} (Tool ID: {tool_id}) for {hours} hours."
        preg_match('/borrow (\d+) unit\(s\) of .*? \(Tool ID: (\d+)\) for (\d+) hours/', $borrowRequest->description, $matches);
        
        $quantity = isset($matches[1]) ? (int)$matches[1] : 1;
        $toolId = isset($matches[2]) ? (int)$matches[2] : null;
        $hours = isset($matches[3]) ? (int)$matches[3] : 1;

        $tool = $toolId ? Tool::find($toolId) : Tool::first();

        if (!$tool || !$tool->inventoryItem) {
            return back()->with('error', 'Tool not found');
        }

        if ($tool->inventoryItem->quantity < $quantity) {
            return back()->with('error', 'Not enough quantity available in inventory');
        }

        $user = $borrowRequest->user;
        $member = $user->member;

        if (!$member) {
            return back()->with('error', 'User is not a member');
        }

        if ($member->volunteer()->exists()) {
            // Volunteer
            $tool->inventoryItem->decrement('quantity', $quantity);
            if ($tool->inventoryItem->quantity === 0) {
                $tool->inventoryItem->update(['status' => 'borrowed']);
            }
            $borrowRequest->update(['status' => 'completed']);
            Log::info("Tool lent to volunteer {$user->id}");
            return back()->with('success', 'Tool lent successfully');
        }

        if ($member->plotLodger()->exists()) {
            // Plot Lodger
            DB::transaction(function () use ($tool, $member, $borrowRequest, $hours, $quantity) {
                for ($i = 0; $i < $quantity; $i++) {
                    $contract = LeaseContract::create([
                        'issueDate' => now(),
                        'startDate' => now(),
                        'endDate' => now()->addHours($hours),
                        'status' => 'pending'
                    ]);

                    ToolLease::create([
                        'contract_id' => $contract->id,
                        'tool_id' => $tool->item_id,
                        'member_id' => $member->user_id
                    ]);
                }

                $borrowRequest->update(['status' => 'completed']);
            });

            Log::info("Pending tool lease sent to plot lodger {$user->id}.");
            return back()->with('success', 'Tool lease sent to plot lodger for signature.');
        }

        return back()->with('error', 'Member type not recognized');
    }
}
