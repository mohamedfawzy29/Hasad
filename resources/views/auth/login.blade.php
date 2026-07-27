@extends('layouts.app')

@section('content')
<div class="flex items-center" style="justify-content: center; min-height: 80vh;">
    <div class="glass-card" style="width: 100%; max-width: 400px; padding: 2.5rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--accent-emerald);">Welcome Back</h2>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control">
                @error('email')
                    <span style="color: var(--danger); font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="form-control">
            </div>

            <div class="flex items-center justify-between mb-4">
                <div style="font-size: 0.875rem;">
                    <a href="{{ route('register') }}" style="color: var(--accent-emerald); text-decoration: none;">Create an account</a>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full" style="padding: 0.75rem;">
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection
