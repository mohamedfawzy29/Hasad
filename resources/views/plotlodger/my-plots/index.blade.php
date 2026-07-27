@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">My Rented Plots</h1>
    <p style="color: var(--text-secondary);">Technical dashboard for your active garden plots</p>
</div>

<div class="plots-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(450px, 1fr)); gap: 2rem;">
    @forelse($plots as $plot)
    <div class="glass-card plot-technical-card" style="padding: 0; overflow: hidden; border-top: 4px solid var(--accent-emerald);">
        <!-- Header -->
        <div style="padding: 1.5rem; background: rgba(16, 185, 129, 0.05); border-bottom: 1px solid var(--glass-border);">
            <div class="flex justify-between items-start">
                <div>
                    <h2 style="color: white; margin-bottom: 0.25rem;">Plot #{{ $plot->id }}</h2>
                    <span style="font-size: 0.85rem; color: var(--accent-emerald); font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                        {{ $plot->location }}
                    </span>
                </div>
                <div class="badge badge-success">Successfully Rented</div>
            </div>
        </div>

        <!-- Technical Content -->
        <div style="padding: 1.5rem;">
            <!-- Row 1: Basic Specs -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <div class="tech-stat">
                    <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.5rem;">Total Area</div>
                    <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $plot->size }} m²</div>
                </div>
                <div class="tech-stat">
                    <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase; margin-bottom: 0.5rem;">Plot Type</div>
                    <div style="font-size: 1.1rem; font-weight: 600; color: white;">{{ ucfirst($plot->type) }} Garden</div>
                </div>
            </div>

            <!-- Row 2: Soil Health -->
            <div class="glass-card" style="background: rgba(255,255,255,0.03); margin-bottom: 2rem; border: 1px solid rgba(255,255,255,0.05);">
                <div class="flex items-center gap-3 mb-3">
                    <span style="font-size: 1.2rem;">🧪</span>
                    <h4 style="color: #60a5fa; margin: 0;">Soil Technical Data</h4>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="flex: 1;">
                        <div style="height: 8px; background: rgba(255,255,255,0.1); border-radius: 4px; overflow: hidden;">
                            @php 
                                $healthValue = match(strtolower($plot->soilHealth)) {
                                    'excellent' => 95,
                                    'good' => 75,
                                    'fair' => 50,
                                    'poor' => 25,
                                    default => 50
                                };
                                $healthColor = match(strtolower($plot->soilHealth)) {
                                    'excellent' => '#10b981',
                                    'good' => '#34d399',
                                    'fair' => '#fbbf24',
                                    'poor' => '#ef4444',
                                    default => '#6b7280'
                                };
                            @endphp
                            <div style="width: {{ $healthValue }}%; height: 100%; background: {{ $healthColor }}; box-shadow: 0 0 10px {{ $healthColor }};"></div>
                        </div>
                    </div>
                    <span style="color: {{ $healthColor }}; font-weight: 700; text-transform: uppercase; font-size: 0.8rem;">{{ $plot->soilHealth }}</span>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.75rem;">
                    Soil health is monitored by our Agricultural Engineers. Last update was recent.
                </p>
            </div>

            <!-- Row 3: Crops & Seeds -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="glass-card" style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.1);">
                    <div class="flex items-center gap-2 mb-2">
                        <span>🌱</span>
                        <h5 style="margin: 0; color: #34d399;">Active Crops</h5>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-secondary); margin: 0;">No active crops registered yet.</p>
                </div>
                <div class="glass-card" style="background: rgba(96, 165, 250, 0.05); border: 1px solid rgba(96, 165, 250, 0.1);">
                    <div class="flex items-center gap-2 mb-2">
                        <span>📦</span>
                        <h5 style="margin: 0; color: #60a5fa;">Seed Stock</h5>
                    </div>
                    <p style="font-size: 0.8rem; color: var(--text-secondary); margin: 0;">0 packs available.</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div style="padding: 1.25rem; background: rgba(0,0,0,0.2); border-top: 1px solid var(--glass-border); display: flex; justify-content: flex-end;">
            <a href="{{ route('plotlodger.my-plots.manage', $plot->id) }}" class="btn btn-secondary btn-sm" style="font-size: 0.75rem;">Manage Planting</a>
        </div>
    </div>
    @empty
    <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🏚️</div>
        <h3 style="color: white;">You don't have any rented plots yet.</h3>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Explore available plots and start your gardening journey today!</p>
        <a href="{{ route('plotlodger.plots.index') }}" class="btn btn-primary">Browse Available Plots</a>
    </div>
    @endforelse
</div>

<style>
.tech-stat {
    padding: 1rem;
    background: rgba(255,255,255,0.02);
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.05);
}
</style>
@endsection
