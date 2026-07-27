<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    // For Inventory Manager
    public function checkStatus(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'user_id' => 'required|exists:users,id'
        ]);

        $invoice = Invoice::where('id', $request->invoice_id)
                          ->where('member_id', $request->user_id)
                          ->first();

        if (!$invoice) {
            return back()->with('error', 'Invalid invoice');
        }

        $localStatus = $invoice->status;
        
        if (in_array($localStatus, ['pending', 'failed'])) {
            $currentStatus = 'paid';
            $invoice->update(['status' => $currentStatus]);
            return back()->with('success', "Payment status updated to {$currentStatus}.");
        }

        if ($localStatus === 'paid') {
            return back()->with('success', "Payment is successfully paid.");
        }

        return back()->with('error', 'Unknown status.');
    }

    // For Plot Lodger - Wallet Payment
    public function processPayment(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();

        try {
            DB::beginTransaction();

            $invoice = Invoice::where('id', $request->invoice_id)
                              ->where('member_id', $user->id)
                              ->where('status', 'unpaid')
                              ->lockForUpdate()
                              ->first();

            if (!$invoice) {
                DB::rollBack();
                return back()->with('error', 'Invalid invoice or already paid');
            }

            $member = $user->member;

            if ($member->cash_balance < $request->amount) {
                DB::rollBack();
                return back()->with('error', 'Insufficient wallet balance. Please top up your wallet first.');
            }

            $member->decrement('cash_balance', $request->amount);

            $invoice->update(['status' => 'paid']);
            
            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $request->amount,
                'status' => 'SUCCESS'
            ]);
            
            DB::commit();
            return back()->with('success', 'Payment successful! Amount deducted from your wallet.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Wallet payment error: " . $e->getMessage());
            return back()->with('error', 'Payment processing error');
        }
    }

    // Wallet Top Up
    public function topup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
        ]);

        $user = auth()->user();
        $member = $user->member;

        if (!$member) {
            return back()->with('error', 'Member record not found.');
        }

        $member->increment('cash_balance', $request->amount);

        return back()->with('success', "Wallet successfully topped up with $" . number_format($request->amount, 2));
    }
}
