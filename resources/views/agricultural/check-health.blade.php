@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Check Plot Health - Plot #{{ $plot->id }}</h1>
    <a href="{{ route('manager.agricultural.index') }}" class="btn btn-secondary">Back to Dashboard</a>
</div>

<div class="glass-card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('manager.agricultural.plots.store-health', $plot) }}" method="POST">
        @csrf
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Plot Status (Optional)</label>
            <select name="status" class="form-control" style="width: 100%;">
                <option value="">-- Do not change status --</option>
                <option value="Available" {{ $plot->status === 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Occupied" {{ $plot->status === 'Occupied' ? 'selected' : '' }}>Occupied</option>
                <option value="Maintenance" {{ $plot->status === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                <option value="Reserved" {{ $plot->status === 'Reserved' ? 'selected' : '' }}>Reserved</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Soil Condition *</label>
            <input type="text" name="soilCondition" class="form-control" style="width: 100%;" required placeholder="e.g., Moisture level good, soil pH optimal">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Weather & Pest Observations *</label>
            <input type="text" name="weatherAndPest" class="form-control" style="width: 100%;" required placeholder="e.g., Clear weather, minor aphid presence">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Findings Details *</label>
            <textarea name="findings" class="form-control" rows="5" style="width: 100%; resize: vertical;" required placeholder="Provide a detailed description of the plot's current health..."></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Recommendations (Optional)</label>
            <textarea name="recommendations" class="form-control" rows="3" style="width: 100%; resize: vertical;" placeholder="Any recommendations for the plot owner or maintenance team?"></textarea>
        </div>

        <div class="flex justify-end mt-6">
            <button type="submit" class="btn btn-primary">Submit Health Check</button>
        </div>
    </form>
</div>
@endsection
