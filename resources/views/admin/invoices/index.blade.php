@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manage Invoices</h1>
</div>

<div class="glass-card">
    <form action="{{ route('admin.invoices.index') }}" method="GET" class="flex gap-4 items-center mb-4">
        <div class="form-group" style="margin-bottom: 0;">
            <select name="status" class="form-control" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="replaced" {{ request('status') === 'replaced' ? 'selected' : '' }}>Replaced</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Member</th>
                    <th>Amount</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>#{{ $invoice->id }}</td>
                    <td>{{ $invoice->member->user->name ?? 'User ' . $invoice->member_id }}</td>
                    <td>${{ number_format($invoice->amount, 2) }}</td>
                    <td><span class="badge badge-secondary">{{ $invoice->purchaseType }}</span></td>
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
                    <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                    <td>
                        <form action="{{ route('admin.invoices.manage', $invoice) }}" method="POST" class="flex gap-2">
                            @csrf
                            @if($invoice->status === 'unpaid')
                                <button type="submit" name="action" value="Send Reminder" class="btn btn-sm btn-primary">Reminder</button>
                                <button type="submit" name="action" value="Cancel" class="btn btn-sm btn-danger">Cancel</button>
                            @endif
                            @if(in_array($invoice->status, ['unpaid', 'cancelled']))
                                <button type="submit" name="action" value="Reissue" class="btn btn-sm btn-secondary">Reissue</button>
                            @endif
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-secondary);">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
