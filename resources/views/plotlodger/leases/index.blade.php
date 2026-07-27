@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">My Lease Contracts</h1>
</div>

<div class="glass-card mb-6" style="margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Plot Leases</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Contract ID</th>
                    <th>Plot Info</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plotLeases as $lease)
                <tr>
                    <td>#{{ $lease->contract_id }}</td>
                    <td>
                        <div style="font-weight: 600; color: var(--accent-emerald);">Plot #{{ $lease->plot_id }}</div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary);">{{ $lease->plot->location }} ({{ $lease->plot->size }}m²)</div>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem;">From: {{ \Carbon\Carbon::parse($lease->leaseContract->startDate)->format('Y-m-d') }}</div>
                        <div style="font-size: 0.9rem;">To: {{ \Carbon\Carbon::parse($lease->leaseContract->endDate)->format('Y-m-d') }}</div>
                    </td>
                    <td>
                        @if($lease->leaseContract->status === 'pending')
                            <span class="badge badge-warning">Awaiting Signature</span>
                        @elseif($lease->leaseContract->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($lease->leaseContract->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($lease->leaseContract->status === 'pending')
                        <div class="flex gap-2">
                            <form action="{{ route('plotlodger.leases.sign', $lease->contract_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Sign Lease</button>
                            </form>
                            <form action="{{ route('plotlodger.leases.decline', $lease->contract_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                            </form>
                        </div>
                        @elseif($lease->leaseContract->status === 'active')
                        <form id="terminate-form-{{ $lease->contract_id }}" action="{{ route('plotlodger.leases.terminate', $lease->contract_id) }}" method="POST">
                            @csrf
                            <button type="button" onclick="confirmTermination({{ $lease->contract_id }})" class="btn btn-sm" style="border: 1px solid var(--danger); color: var(--danger); background: transparent;">Request to Stop Renting</button>
                        </form>
                        @else
                            <span style="color: var(--text-secondary); font-size: 0.85rem;">No actions available</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        You don't have any plot lease contracts yet. Browse available plots to start!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="glass-card">
    <h3 style="margin-bottom: 1.5rem; color: #60a5fa;">Tool Leases</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Contract ID</th>
                    <th>Tool Info</th>
                    <th>Rental Period</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($toolLeases as $lease)
                <tr>
                    <td>#{{ $lease->contract_id }}</td>
                    <td>
                        <div style="font-weight: 600; color: #60a5fa;">{{ $lease->tool->inventoryItem->name ?? 'Unknown Tool' }}</div>
                        <div style="font-size: 0.85rem; color: var(--text-secondary);">Tool ID: #{{ $lease->tool_id }}</div>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem;">From: {{ \Carbon\Carbon::parse($lease->leaseContract->startDate)->format('Y-m-d H:i') }}</div>
                        <div style="font-size: 0.9rem;">To: {{ \Carbon\Carbon::parse($lease->leaseContract->endDate)->format('Y-m-d H:i') }}</div>
                    </td>
                    <td>
                        @if($lease->leaseContract->status === 'pending')
                            <span class="badge badge-warning">Awaiting Signature</span>
                        @elseif($lease->leaseContract->status === 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-secondary">{{ ucfirst($lease->leaseContract->status) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($lease->leaseContract->status === 'pending')
                        <div class="flex gap-2">
                            <form action="{{ route('plotlodger.leases.sign', $lease->contract_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Sign Lease</button>
                            </form>
                            <form action="{{ route('plotlodger.leases.decline', $lease->contract_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Decline</button>
                            </form>
                        </div>
                        @else
                            <span style="color: var(--text-secondary); font-size: 0.85rem;">No actions available</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        You don't have any tool lease contracts.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmTermination(contractId) {
    Swal.fire({
        title: 'Terminate Lease?',
        text: "You are about to send a request to the admin to stop renting this plot. This cannot be undone once approved.",
        icon: 'warning',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Request Termination',
        cancelButtonText: 'Not now'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('terminate-form-' + contractId).submit();
        }
    });
}
</script>
@endsection
