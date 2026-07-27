@extends('layouts.app')

@section('content')
<div class="flex items-center" style="justify-content: center; min-height: 80vh;">
    <div class="glass-card" style="width: 100%; max-width: 500px; padding: 2.5rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--accent-emerald);">Join EcoGarden</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control">
                @error('name')
                    <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control">
                @error('email')
                    <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="flex gap-4">
                <div class="form-group w-full">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" required class="form-control">
                    @error('password')
                        <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group w-full">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Select Your Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="member">Member</option>
                    <option value="manager">Manager</option>
                </select>
                @error('role')
                    <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div id="member-fields" style="display: block;">
                <div class="form-group">
                    <label class="form-label" for="member_type">Member Type</label>
                    <select id="member_type" name="member_type" class="form-control">
                        <option value="plot_lodger">Plot Lodger</option>
                        <option value="volunteer">Volunteer</option>
                    </select>
                    @error('member_type')
                        <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div id="manager-fields" style="display: none;">
                <div class="form-group">
                    <label class="form-label" for="specialty">Manager Specialty</label>
                    <select id="specialty" name="specialty" class="form-control">
                        <option value="Inventory Manager">Inventory Manager</option>
                        <option value="Marketplace Manager">Marketplace Manager</option>
                        <option value="Agricultural Engineer">Agricultural Engineer</option>
                    </select>
                    @error('specialty')
                        <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between mb-4">
                <div style="font-size: 0.875rem;">
                    <a href="{{ route('login') }}" style="color: var(--text-secondary); text-decoration: none;">Already have an account?</a>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full" style="padding: 0.75rem;">
                Create Account
            </button>
        </form>

        <script>
            document.getElementById('role').addEventListener('change', function() {
                const memberFields = document.getElementById('member-fields');
                const managerFields = document.getElementById('manager-fields');
                
                memberFields.style.display = (this.value === 'member') ? 'block' : 'none';
                managerFields.style.display = (this.value === 'manager') ? 'block' : 'none';
            });
            
            // Trigger initial state
            const roleSelect = document.getElementById('role');
            document.getElementById('member-fields').style.display = (roleSelect.value === 'member') ? 'block' : 'none';
            document.getElementById('manager-fields').style.display = (roleSelect.value === 'manager') ? 'block' : 'none';
        </script>
    </div>
</div>
@endsection
