@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Inspection Request #{{ $request->id }} Details</h1>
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
        <label class="form-label">Issue Description</label>
        <div class="form-control" style="min-height: 100px; white-space: pre-wrap;">{{ $request->description }}</div>
    </div>

    @if(isset($plot))
    <div class="form-group">
        <label class="form-label">Plot Information</label>
        <div class="form-control" style="min-height: auto;">
            <div><strong>Plot ID:</strong> {{ $plot->id }}</div>
            <div><strong>Location:</strong> {{ $plot->location }}</div>
            <div><strong>Size:</strong> {{ $plot->size }} m²</div>
            <div><strong>Soil Health:</strong> {{ ucfirst($plot->soilHealth) }}</div>
        </div>
    </div>
    @endif

    @if($request->status === 'pending')
    <div class="flex gap-2 mt-4">
        <form action="{{ route('manager.agricultural.inspections.accept', $request) }}" method="POST" id="accept-form">
            @csrf
            <button type="button" onclick="confirmAcceptInspection()" class="btn btn-primary">Accept & Inspect</button>
        </form>

        <form action="{{ route('manager.agricultural.inspections.reject', $request) }}" method="POST" id="reject-form">
            @csrf
            <button type="button" onclick="confirmRejectInspection()" class="btn btn-danger">Reject Request</button>
        </form>
    </div>
    @elseif($request->status === 'accepted')
    <div class="form-group" style="margin-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 2rem;">
        <h3 style="color: var(--accent-emerald); margin-bottom: 1rem;">📋 Submit Inspection Report</h3>
        <form action="{{ route('manager.agricultural.inspections.complete', $request) }}" method="POST" id="report-form">
            @csrf
            
            <label class="form-label">Inspection Findings</label>
            <textarea name="findings" class="form-control" placeholder="Describe what you found during the inspection (e.g., pest damage, soil issues, water drainage problems, etc.)" rows="5" required></textarea>

            <label class="form-label" style="margin-top: 1rem;">Recommendations (Optional)</label>
            <textarea name="recommendations" class="form-control" placeholder="Provide recommendations for improvement or remedial actions" rows="4"></textarea>

            <button type="button" onclick="confirmSubmitReport()" class="btn btn-primary" style="margin-top: 1rem;">Submit Report to Admin</button>
        </form>
    </div>
    @elseif($request->status === 'completed')
    <div class="alert alert-success" style="margin-top: 2rem;">
        ✅ This inspection has been completed and the report has been submitted to the admin.
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function confirmAcceptInspection() {
    Swal.fire({
        title: 'Accept Inspection Request?',
        text: 'You will need to visit the plot to conduct the inspection and submit your findings.',
        icon: 'question',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, accept it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('accept-form').submit();
        }
    });
}

function confirmRejectInspection() {
    Swal.fire({
        title: 'Reject Request?',
        text: 'Are you sure you want to reject this inspection request?',
        icon: 'warning',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, reject it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('reject-form').submit();
        }
    });
}

function confirmSubmitReport() {
    const findings = document.querySelector('textarea[name="findings"]').value;
    if (!findings.trim()) {
        Swal.fire({
            title: 'Missing Findings',
            text: 'Please describe your inspection findings before submitting.',
            icon: 'warning',
            background: '#1a1a1a',
            color: '#ffffff',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    Swal.fire({
        title: 'Submit Inspection Report?',
        text: 'The report will be sent to the admin for review.',
        icon: 'question',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, submit report',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('report-form').submit();
        }
    });
}
</script>
@endsection
