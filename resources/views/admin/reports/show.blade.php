@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Review Report #{{ $report->id }}</h1>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">&larr; Back to Reports</a>
</div>

<div class="glass-card" style="max-width: 800px;">
    <div class="flex gap-4 mb-4">
        <div class="form-group w-full">
            <label class="form-label">Sender</label>
            <div class="form-control">{{ $report->sender->name ?? 'Unknown' }}</div>
        </div>
        <div class="form-group w-full">
            <label class="form-label">Type</label>
            <div class="form-control">{{ $report->type }}</div>
        </div>
        <div class="form-group w-full">
            <label class="form-label">Date</label>
            <div class="form-control">{{ $report->date }}</div>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Description / Content</label>
        <div class="form-control" style="min-height: 120px;">{{ $report->description }}</div>
    </div>

    <hr style="border-color: rgba(255,255,255,0.1); margin: 2rem 0;">

    <form action="{{ route('admin.reports.manage', $report) }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Feedback (Optional)</label>
            <textarea name="feedback" class="form-control" rows="3" placeholder="Provide reason for rejection or requested changes..."></textarea>
        </div>

        <div class="flex gap-2 mt-4">
            <button type="submit" name="action" value="Mark as Reviewed" class="btn" style="background: var(--accent-emerald); color: white;">Mark as Reviewed</button>
            <button type="submit" name="action" value="Request Changes" class="btn" style="background: var(--warning); color: white;">Request Changes</button>
            <button type="submit" name="action" value="Reject" class="btn btn-danger">Reject Report</button>
        </div>
    </form>
</div>
@endsection
