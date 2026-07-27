<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $volunteer = $user->member->volunteer;
        
        // Fetch all assigned shifts
        $allShifts = Shift::whereJsonContains('volunteers', $user->name)
            ->orderBy('date', 'desc')
            ->get();

        // Split into pending and completed
        $shifts = $allShifts->filter(function($s) use ($user) {
            $completedBy = is_array($s->completed_by) ? $s->completed_by : [];
            return !in_array($user->id, $completedBy);
        });

        $completedShifts = $allShifts->filter(function($s) use ($user) {
            $completedBy = is_array($s->completed_by) ? $s->completed_by : [];
            return in_array($user->id, $completedBy);
        });

        return view('volunteer.index', compact('volunteer', 'shifts', 'completedShifts'));
    }

    public function completeShift(Request $request, Shift $shift)
    {
        $request->validate([
            'report_description' => 'required|string|min:10|max:2000',
            'report_status'      => 'required|string',
        ]);

        $user = Auth::user();
        $volunteer = $user->member->volunteer;

        // Check if already completed
        $completedBy = $shift->completed_by ?? [];
        if (in_array($user->id, $completedBy)) {
            return back()->with('error', 'You have already completed this shift!');
        }

        // Add hours to volunteer
        $volunteer->increment('hoursWorked', $shift->hours);

        // Mark as completed by this user
        $completedBy[] = $user->id;
        $shift->update(['completed_by' => $completedBy]);

        // Save the report
        \App\Models\Report::create([
            'sender_id'   => $user->id,
            'type'        => 'Shift Report',
            'description' => "[Status: {$request->report_status}] {$request->report_description}",
            'date'        => now()->toDateString(),
        ]);

        return back()->with('success', "Shift completed and report submitted! {$shift->hours} hours added to your profile.");
    }

    public function invoices()
    {
        $user = Auth::user();
        $invoices = \App\Models\Invoice::with('payments')
            ->where('member_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('volunteer.invoices', compact('invoices', 'user'));
    }

    public function topup(Request $request)
    {
        $request->validate(['amount' => 'required|numeric|min:1|max:10000']);

        $user = Auth::user();
        $member = $user->member;

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $user, $member) {
            $member->increment('cash_balance', $request->amount);

            $invoice = \App\Models\Invoice::create([
                'member_id' => $user->id,
                'amount' => $request->amount,
                'status' => 'paid',
                'purchaseType' => 'Wallet Top-Up',
            ]);

            \App\Models\Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $request->amount,
                'status' => 'SUCCESS',
            ]);
        });

        return back()->with('success', '$' . number_format($request->amount, 2) . ' added to your wallet.');
    }

    public function processPayment(Request $request)
    {
        $request->validate(['invoice_id' => 'required|exists:invoices,id']);

        $user = Auth::user();
        $member = $user->member;
        $invoice = \App\Models\Invoice::findOrFail($request->invoice_id);

        if ($member->cash_balance < $invoice->amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($invoice, $member) {
            $member->decrement('cash_balance', $invoice->amount);
            $invoice->update(['status' => 'paid']);
            \App\Models\Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $invoice->amount,
                'status' => 'SUCCESS',
            ]);
        });

        return back()->with('success', 'Payment processed successfully.');
    }
}
