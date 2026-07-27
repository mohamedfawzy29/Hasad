@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manage Reports</h1>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sender</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr>
                    <td>#{{ $report->id }}</td>
                    <td>{{ $report->sender->name ?? 'Unknown' }}</td>
                    <td><span class="badge badge-secondary">{{ $report->type }}</span></td>
                    <td>{{ $report->date }}</td>
                    <td>
                        <a href="{{ route('admin.reports.show', $report->id) }}" class="btn btn-sm btn-primary">Review</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-secondary);">No reports submitted.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
