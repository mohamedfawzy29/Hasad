<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('member.user');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->get();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function manage(Request $request, Invoice $invoice)
    {
        $request->validate([
            'action' => 'required|in:Cancel,Reissue,Send Reminder'
        ]);

        $action = $request->action;
        $status = $invoice->status;

        if ($action === 'Cancel' && $status === 'unpaid') {
            $invoice->update(['status' => 'cancelled']);
            Log::info("Invoice {$invoice->id} cancelled by admin.");
            return back()->with('success', 'Invoice cancelled successfully.');
        }

        if ($action === 'Reissue' && in_array($status, ['cancelled', 'unpaid'])) {
            DB::transaction(function () use ($invoice) {
                $newInvoice = $invoice->replicate();
                $newInvoice->status = 'unpaid';
                $newInvoice->created_at = now();
                $newInvoice->save();

                $invoice->update(['status' => 'replaced']);
                Log::info("Invoice {$invoice->id} reissued as {$newInvoice->id} by admin.");
            });
            return back()->with('success', 'Invoice reissued successfully.');
        }

        if ($action === 'Send Reminder' && $status === 'unpaid') {
            Log::info("Reminder sent to user for invoice {$invoice->id}.");
            return back()->with('success', 'Reminder sent successfully.');
        }

        Log::warning("Action {$action} not allowed for invoice {$invoice->id} with status {$status}.");
        return back()->with('error', 'Action not allowed for the current invoice status.');
    }
}
