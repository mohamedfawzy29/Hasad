@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Request #{{ $userRequest->id }} Details</h1>
    <a href="{{ route('admin.requests.index') }}" class="btn btn-secondary">&larr; Back to Requests</a>
</div>

<div class="glass-card" style="max-width: 600px;">
    <div class="form-group">
        <label class="form-label">Requested By</label>
        <div class="form-control">{{ $userRequest->user->name ?? 'Unknown' }} ({{ $userRequest->user->email ?? '' }})</div>
    </div>
    
    <div class="form-group">
        <label class="form-label">Type</label>
        <div class="form-control">{{ $userRequest->type }}</div>
    </div>

    <div class="form-group">
        <label class="form-label">Status</label>
        <div class="form-control">{{ ucfirst($userRequest->status) }}</div>
    </div>
    
    <div class="form-group">
        <label class="form-label">Date Submitted</label>
        <div class="form-control">{{ $userRequest->date }}</div>
    </div>

    <div class="form-group">
        <label class="form-label">Description</label>
        <div class="form-control" style="min-height: 100px;">{{ $userRequest->description }}</div>
    </div>

    <div class="flex gap-2 mt-4">
        <form id="approve-form" action="{{ route('admin.requests.approve', $userRequest->id) }}" method="POST">
            @csrf
            <button type="button" onclick="confirmApprove()" class="btn btn-primary">Send Lease Offer</button>
        </form>
        
        <form id="reject-form" action="{{ route('admin.requests.reject', $userRequest->id) }}" method="POST">
            @csrf
            <button type="button" onclick="confirmReject()" class="btn btn-danger">Reject</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmApprove() {
    Swal.fire({
        title: 'Approve Request?',
        text: "This will create a lease contract and send it to the member for signing.",
        icon: 'question',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Send Offer'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('approve-form').submit();
        }
    });
}

function confirmReject() {
    Swal.fire({
        title: 'Reject Request?',
        text: "Are you sure you want to reject this request?",
        icon: 'warning',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Reject'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('reject-form').submit();
        }
    });
}
</script>
@endsection
