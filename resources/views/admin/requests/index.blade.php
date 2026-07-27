@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Pending Requests</h1>
    <a href="{{ route('admin.requests.index') }}" class="btn btn-secondary">Refresh List</a>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>{{ $req->user->name ?? 'Unknown' }}</td>
                    <td><span class="badge badge-info">{{ $req->type }}</span></td>
                    <td>
                        <span class="badge {{ $req->status === 'pending' ? 'badge-warning' : 'badge-secondary' }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td>{{ $req->date }}</td>
                    <td>
                        <a href="{{ route('admin.requests.show', $req->id) }}" class="btn btn-sm btn-primary">View Details</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary);">No pending requests.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
