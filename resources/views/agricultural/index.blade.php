@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Agricultural Management</h1>
</div>

<div class="glass-card">
    <h3 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Garden Plots Status</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Plot #</th>
                    <th>Size</th>
                    <th>Current Status</th>
                    <th>Owner</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plots as $plot)
                <tr>
                    <td>Plot {{ $plot->id }}</td>
                    <td>{{ $plot->size }} m²</td>
                    <td>
                        <span class="badge {{ $plot->status === 'Occupied' ? 'badge-success' : ($plot->status === 'Maintenance' ? 'badge-warning' : 'badge-info') }}">
                            {{ $plot->status }}
                        </span>
                    </td>
                    <td>{{ $plot->plotLeases->first()->member->user->name ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('manager.agricultural.plots.check-health', $plot) }}" class="btn btn-sm btn-secondary" style="background: var(--accent-emerald); border-color: var(--accent-emerald);">Check Plot Health</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="glass-card">
    <h3 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Pending Planting Requests</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Requester</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plantingRequests as $request)
                <tr>
                    <td>{{ $request->type }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($request->description, 50) }}</td>
                    <td>{{ $request->user->name }}</td>
                    <td><span class="badge badge-info">{{ $request->status }}</span></td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('manager.agricultural.requests.show', $request) }}" class="btn btn-sm btn-primary">View Details</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-secondary);">No pending planting requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="glass-card">
    <h3 style="margin-bottom: 1.5rem; color: #f59e0b;">Pending Plot Inspection Requests</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Issue Description</th>
                    <th>Requester</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inspectionRequests as $request)
                <tr>
                    <td>{{ $request->type }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($request->description, 50) }}</td>
                    <td>{{ $request->user->name }}</td>
                    <td><span class="badge" style="background: #f59e0b; color: #000;">{{ $request->status }}</span></td>
                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('manager.agricultural.inspections.show', $request) }}" class="btn btn-sm btn-warning">View Details</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: var(--text-secondary);">No pending inspection requests.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
