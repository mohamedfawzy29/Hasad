@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Manage Users</h1>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('addUserModal').style.display = 'block'">Add New User</button>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="glass-card" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 100; min-width: 500px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); padding: 2rem; border: 1px solid rgba(255,255,255,0.1);">
    <h2 style="margin-bottom: 1.5rem; color: var(--accent-emerald);">Add New User</h2>
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Role</label>
            <select name="role" id="admin_role_select" class="form-control" required>
                <option value="member">Member</option>
                <option value="manager">Manager</option>
                <option value="admin">System Admin</option>
            </select>
        </div>
        <div id="admin_member_fields" style="display: block;">
            <div class="form-group">
                <label class="form-label">Member Type</label>
                <select name="member_type" class="form-control">
                    <option value="plot_lodger">Plot Lodger</option>
                    <option value="volunteer">Volunteer</option>
                </select>
            </div>
        </div>
        <div id="admin_manager_fields" style="display: none;">
            <div class="form-group">
                <label class="form-label">Specialty</label>
                <select name="specialty" class="form-control">
                    <option value="Inventory Manager">Inventory Manager</option>
                    <option value="Marketplace Manager">Marketplace Manager</option>
                    <option value="Agricultural Engineer">Agricultural Engineer</option>
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-2 mt-6">
            <button type="button" class="btn btn-secondary" onclick="document.getElementById('addUserModal').style.display = 'none'">Cancel</button>
            <button type="submit" class="btn btn-primary">Create User</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('admin_role_select').addEventListener('change', function() {
        document.getElementById('admin_member_fields').style.display = (this.value === 'member') ? 'block' : 'none';
        document.getElementById('admin_manager_fields').style.display = (this.value === 'manager') ? 'block' : 'none';
    });

    function toggleSubtype(userId, role) {
        document.getElementById('member_type_' + userId).style.display  = (role === 'member')  ? 'block' : 'none';
        document.getElementById('specialty_'    + userId).style.display  = (role === 'manager') ? 'block' : 'none';
        document.getElementById('spacer_'       + userId).style.display  = (role === 'admin')   ? 'block' : 'none';
        document.getElementById('spacer_'       + userId).style.height   = '32px';
    }
</script>

<div class="glass-card">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex gap-4 items-center mb-4">
        <div class="form-group" style="margin-bottom: 0;">
            <select name="role" class="form-control" onchange="this.form.submit()">
                <option value="">All Roles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>Member</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table style="table-layout: fixed;">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 150px;">Name</th>
                    <th style="width: 250px;">Email</th>
                    <th style="width: 110px;">Role</th>
                    <th style="width: 130px;">Subtype</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $user->name }}</td>
                    <td style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'admin' ? 'badge-danger' : ($user->role === 'manager' ? 'badge-info' : 'badge-success') }}" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        @if($user->role === 'manager')
                            <span class="badge badge-info" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">{{ $user->manager->specialty ?? '—' }}</span>
                        @elseif($user->role === 'member')
                            @if($user->member && $user->member->volunteer)
                                <span class="badge badge-success" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">Volunteer</span>
                            @elseif($user->member && $user->member->plotLodger)
                                <span class="badge badge-success" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">Plot Lodger</span>
                            @else
                                <span class="badge" style="background: rgba(148,163,184,0.15); color: var(--text-secondary); font-size: 0.65rem; padding: 0.2rem 0.4rem;">Member</span>
                            @endif
                        @else
                            <span class="badge" style="background: rgba(148,163,184,0.15); color: var(--text-secondary); font-size: 0.65rem; padding: 0.2rem 0.4rem;">—</span>
                        @endif
                    </td>
                    <td style="padding: 0.75rem;">
                        <form action="{{ route('admin.users.manage', $user) }}" method="POST" class="flex gap-3 items-center">
                            @csrf
                            <div class="flex gap-2 items-center">
                                <select name="role" id="role_{{ $user->id }}" class="form-control" style="width: 90px; padding: 0.25rem 0.5rem; font-size: 0.75rem; height: 32px;" onchange="toggleSubtype({{ $user->id }}, this.value)">
                                    <option value="admin"    {{ $user->role === 'admin'    ? 'selected' : '' }}>Admin</option>
                                    <option value="manager"  {{ $user->role === 'manager'  ? 'selected' : '' }}>Manager</option>
                                    <option value="member"   {{ $user->role === 'member'   ? 'selected' : '' }}>Member</option>
                                </select>

                                <div style="width: 100px;">
                                    {{-- Member subtype --}}
                                    <select name="member_type" id="member_type_{{ $user->id }}" class="form-control" style="width: 100%; padding: 0.25rem 0.5rem; font-size: 0.7rem; height: 32px; display: {{ $user->role === 'member' ? 'block' : 'none' }};">
                                        <option value="plot_lodger" {{ ($user->member && $user->member->plotLodger) ? 'selected' : '' }}>Lodger</option>
                                        <option value="volunteer"   {{ ($user->member && $user->member->volunteer)  ? 'selected' : '' }}>Volunteer</option>
                                    </select>

                                    {{-- Manager specialty --}}
                                    <select name="specialty" id="specialty_{{ $user->id }}" class="form-control" style="width: 100%; padding: 0.25rem 0.5rem; font-size: 0.7rem; height: 32px; display: {{ $user->role === 'manager' ? 'block' : 'none' }};">
                                        <option value="Inventory Manager"   {{ ($user->manager && $user->manager->specialty === 'Inventory Manager')   ? 'selected' : '' }}>Inventory</option>
                                        <option value="Marketplace Manager" {{ ($user->manager && $user->manager->specialty === 'Marketplace Manager') ? 'selected' : '' }}>Market</option>
                                        <option value="Agricultural Engineer" {{ ($user->manager && $user->manager->specialty === 'Agricultural Engineer') ? 'selected' : '' }}>Agri Eng</option>
                                    </select>

                                    {{-- Spacer --}}
                                    <div id="spacer_{{ $user->id }}" style="height: 32px; display: {{ $user->role === 'admin' ? 'block' : 'none' }};"></div>
                                </div>
                                
                                <button type="submit" name="action" value="Edit Role" class="btn btn-sm btn-secondary" style="padding: 0 0.75rem; font-size: 0.75rem; height: 32px;" title="Update Role">Update</button>
                            </div>
                            
                            <div class="flex gap-2" style="border-left: 1px solid rgba(255,255,255,0.1); padding-left: 0.75rem;">
                                <button type="submit" name="action" value="Suspend" class="btn btn-sm" style="background: var(--warning); color: white; width: 32px; height: 32px; padding: 0; font-size: 0.8rem; border-radius: 6px;" title="Suspend">S</button>
                                <button type="submit" name="action" value="Activate" class="btn btn-sm btn-primary" style="width: 32px; height: 32px; padding: 0; font-size: 0.8rem; border-radius: 6px;" title="Activate">A</button>
                                <button type="submit" name="action" value="Delete" class="btn btn-sm btn-danger" style="width: 32px; height: 32px; padding: 0; font-size: 0.8rem; border-radius: 6px;" onclick="return confirm('Confirm delete?')" title="Delete">×</button>
                            </div>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-secondary);">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
