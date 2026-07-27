@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Request #{{ $request->id }} Details</h1>
    <a href="{{ route('manager.agricultural.index') }}" class="btn btn-secondary">&larr; Back to Dashboard</a>
</div>

<div class="glass-card" style="max-width: 700px;">
    <div class="form-group">
        <label class="form-label">Requested By</label>
        <div class="form-control">{{ $request->user->name ?? 'Unknown' }} ({{ $request->user->email ?? '' }})</div>
    </div>

    <div class="form-group">
        <label class="form-label">Type</label>
        <div class="form-control">{{ $request->type }}</div>
    </div>

    <div class="form-group">
        <label class="form-label">Status</label>
        <div class="form-control">{{ ucfirst($request->status) }}</div>
    </div>

    <div class="form-group">
        <label class="form-label">Date Submitted</label>
        <div class="form-control">{{ $request->date }}</div>
    </div>

    <div class="form-group">
        <label class="form-label">Description</label>
        <div class="form-control" style="min-height: 100px; white-space: pre-wrap;">{{ $request->description }}</div>
    </div>

    @php
        preg_match('/Order #(\d+): Purchased and requested to plant (\d+) units of (.+) in Plot #(\d+)/', $request->description, $matches);
        $orderId = $matches[1] ?? null;
        $quantity = $matches[2] ?? null;
        $seedName = $matches[3] ?? null;
        $plotId = $matches[4] ?? null;
    @endphp

    @if($orderId || $plotId)
    <div class="form-group">
        <label class="form-label">Planting Details</label>
        <div class="form-control" style="min-height: auto;">
            <div><strong>Order ID:</strong> {{ $orderId ?? 'N/A' }}</div>
            <div><strong>Plot ID:</strong> {{ $plotId ?? 'N/A' }}</div>
            <div><strong>Seed Type:</strong> {{ $seedName ?? 'N/A' }}</div>
            <div><strong>Quantity:</strong> {{ $quantity ?? 'N/A' }}</div>
        </div>
    </div>
    @endif

    @if(isset($plot))
    <div class="form-group">
        <label class="form-label">Plot Info</label>
        <div class="form-control" style="min-height: auto;">
            <div><strong>Location:</strong> {{ $plot->location }}</div>
            <div><strong>Size:</strong> {{ $plot->size }} m²</div>
        </div>
    </div>
    @endif

    @if($request->status === 'pending')
    <div class="flex gap-2 mt-4">
        <form action="{{ route('manager.agricultural.requests.approve', $request) }}" method="POST" id="approve-form">
            @csrf
            <button type="button" onclick="confirmApprove()" class="btn btn-primary">Approve Request</button>
        </form>

        <form action="{{ route('manager.agricultural.requests.reject', $request) }}" method="POST" id="reject-form">
            @csrf
            <button type="button" onclick="confirmReject()" class="btn btn-danger">Reject Request</button>
        </form>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function confirmApprove() {
    Swal.fire({
        title: 'Approve Request?',
        text: 'This will allow the plot lodger to begin planting the approved seeds.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, approve it',
        background: '#1a1a1a',
        color: '#ffffff',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('approve-form').submit();
        }
    });
}

function confirmReject() {
    Swal.fire({
        title: 'Reject Request?',
        text: 'This will prevent the plot lodger from planting these seeds in the plot.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, reject it',
        background: '#1a1a1a',
        color: '#ffffff',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('reject-form').submit();
        }
    });
}
</script>
@endsection