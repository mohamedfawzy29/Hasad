@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">My Invoices</h1>
</div>

<div class="glass-card" style="margin-bottom: 2rem; display: flex; align-items: center; gap: 2rem; padding: 2rem; border-left: 5px solid #3b82f6;">
    <div style="background: rgba(59, 130, 246, 0.1); width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💰</div>
    <div style="flex: 1;">
        <h3 style="color: #60a5fa; margin-bottom: 0.25rem;">Wallet Balance</h3>
        <div style="font-size: 2rem; font-weight: 800; color: white;">${{ number_format($user->member->cash_balance, 2) }}</div>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('topupModal').style.display = 'block'">+ Top Up Wallet</button>
</div>

<!-- Top Up Modal -->
<div id="topupModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 1000; min-width: 400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
    <h3 style="margin-bottom: 1rem; color: #60a5fa;">Add Funds to Wallet</h3>
    <form action="{{ route('plotlodger.wallet.topup') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Amount to Add ($)</label>
            <input type="number" name="amount" class="form-control" placeholder="Enter amount (e.g. 50)" min="1" max="10000" required>
        </div>
        <div class="form-group" style="margin-top: 1rem;">
            <label class="form-label">Payment Method (Mock)</label>
            <select class="form-control" disabled>
                <option selected>Saved Credit Card (...4242)</option>
            </select>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('topupModal').style.display = 'none'">Cancel</button>
            <button type="submit" class="btn btn-primary">Add Funds Now</button>
        </div>
    </form>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Date Issued</th>
                    <th>Status</th>
                    <th>Payment</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td><span class="badge badge-secondary">{{ $invoice->purchaseType }}</span></td>
                    <td style="font-weight: 600;">${{ number_format($invoice->amount, 2) }}</td>
                    <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                    <td>
                        @php
                            $badgeClass = match($invoice->status) {
                                'paid' => 'badge-success',
                                'unpaid' => 'badge-warning',
                                'cancelled' => 'badge-danger',
                                default => 'badge-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($invoice->status) }}</span>
                    </td>
                    <td>
                        @if($invoice->status === 'unpaid')
                            <button type="button" class="btn btn-sm btn-primary" onclick="document.getElementById('payModal-{{ $invoice->id }}').style.display = 'block'">Pay Now</button>
                            
                            <!-- Payment Modal -->
                            <div id="payModal-{{ $invoice->id }}" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 100; min-width: 400px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
                                <h3 style="margin-bottom: 1rem;">Process Payment</h3>
                                <form action="{{ route('plotlodger.payment.process') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                                    <input type="hidden" name="amount" value="{{ $invoice->amount }}">
                                    <input type="hidden" name="payment_method" value="wallet">
                                    
                                    <div class="form-group">
                                        <label class="form-label">Amount Due</label>
                                        <div class="form-control" style="background: rgba(255,255,255,0.05); font-weight: bold;">
                                            ${{ number_format($invoice->amount, 2) }}
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label">Payment Source</label>
                                        <div class="form-control" style="background: rgba(16, 185, 129, 0.1); border-color: var(--accent-emerald); color: #34d399; font-weight: 500;">
                                            Wallet Balance (Available: ${{ number_format($user->member->cash_balance, 2) }})
                                        </div>
                                    </div>

                                    <div class="flex justify-end gap-2 mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="document.getElementById('payModal-{{ $invoice->id }}').style.display = 'none'">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Confirm Payment</button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <button class="btn btn-sm btn-secondary" disabled>Paid</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary);">You have no invoices.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
