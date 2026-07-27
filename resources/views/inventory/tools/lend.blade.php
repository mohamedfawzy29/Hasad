@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Lend Tools</h1>
</div>

<div class="glass-card">
    <h3 style="margin-bottom: 1rem;">Approved Borrow Requests Pending Lend</h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>User</th>
                    <th>Date Requested</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td>#{{ $req->id }}</td>
                    <td>
                        {{ $req->user->name ?? 'Unknown' }}
                        @if($req->user && $req->user->member && $req->user->member->volunteer()->exists())
                            <span class="badge badge-info" style="margin-left: 0.5rem;">Volunteer</span>
                        @elseif($req->user && $req->user->member && $req->user->member->plotLodger()->exists())
                            <span class="badge badge-warning" style="margin-left: 0.5rem;">Plot Lodger</span>
                        @endif
                    </td>
                    <td>{{ $req->date }}</td>
                    <td>{{ Str::limit($req->description, 50) }}</td>
                    <td>
                        <form action="{{ route('manager.tools.lend.process', $req) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">Lend Tool</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-secondary);">No pending tool requests.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
