<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class PlotLodgerInvoiceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $invoices = Invoice::with('payments')
            ->where('member_id', $user->id)
            ->get();

        return view('plotlodger.invoices.index', compact('invoices', 'user'));
    }
}
