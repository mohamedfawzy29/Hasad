@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Available Garden Plots</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($plots as $plot)
    <div class="glass-card flex flex-col justify-between" style="transition: transform 0.3s ease; height: 100%;">
        <div>
            <div style="background: rgba(16, 185, 129, 0.1); width: 100%; height: 150px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; border: 1px dashed var(--accent-emerald);">
                <span style="font-size: 3rem;">🌱</span>
            </div>
            
            <h3 style="color: var(--accent-emerald); margin-bottom: 0.5rem;">Plot #{{ $plot->id }}</h3>
            <div class="flex flex-wrap gap-2 mb-3">
                <span class="badge badge-success">Available</span>
                <span class="badge badge-info" style="background: rgba(59, 130, 246, 0.1); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.2);">{{ $plot->type }}</span>
            </div>

            <div style="color: var(--text-secondary); font-size: 0.9rem; display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>📍</span> <strong>Location:</strong> {{ $plot->location }}
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>📐</span> <strong>Size:</strong> {{ $plot->size }} sq.m
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span>🌱</span> <strong>Soil Health:</strong> {{ $plot->soilHealth }}
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: auto;">
            <button onclick="viewPlotDetails({{ json_encode($plot) }})" class="btn btn-secondary" style="height: 35px; padding: 0; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; justify-content: center; width: 100%;">
                Details
            </button>
            <form id="rent-form-{{ $plot->id }}" action="{{ route('plotlodger.plots.request') }}" method="POST" style="margin: 0;">
                @csrf
                <input type="hidden" name="plot_id" value="{{ $plot->id }}">
                <button type="button" onclick="confirmRent({{ $plot->id }})" class="btn btn-primary" style="height: 35px; padding: 0; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; justify-content: center; width: 100%;">
                    Rent Plot
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="lg:col-span-3 glass-card" style="text-align: center; padding: 4rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">🍃</div>
        <h3 style="color: var(--text-secondary);">All plots are currently occupied.</h3>
        <p style="color: var(--text-secondary);">Please check back later for newly available spaces.</p>
    </div>
    @endforelse
</div>

<script>
function viewPlotDetails(plot) {
    Swal.fire({
        title: `<span style="color: var(--accent-emerald)">Plot #${plot.id} Details</span>`,
        html: `
            <div style="text-align: left; color: white; padding: 1rem;">
                <div style="margin-bottom: 1.5rem; background: rgba(255,255,255,0.05); padding: 1rem; border-radius: 12px; border-left: 4px solid var(--accent-emerald);">
                    <h4 style="color: var(--accent-emerald); margin-bottom: 0.5rem;">Description</h4>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: #d1d5db;">${plot.description || 'No detailed description available for this plot.'}</p>
                </div>
                
                <div style="display: grid; grid-template-cols: 1fr 1fr; gap: 1rem;">
                    <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 10px;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Location</span>
                        <strong style="font-size: 1.1rem;">📍 ${plot.location}</strong>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 10px;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Total Size</span>
                        <strong style="font-size: 1.1rem;">📐 ${plot.size} m²</strong>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 10px;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Plot Type</span>
                        <strong style="font-size: 1.1rem;">🌿 ${plot.type}</strong>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 10px;">
                        <span style="display: block; font-size: 0.8rem; color: var(--text-secondary); text-transform: uppercase;">Soil Status</span>
                        <strong style="font-size: 1.1rem; color: #fbbf24;">✨ ${plot.soilHealth}</strong>
                    </div>
                </div>
            </div>
        `,
        background: '#1a1a1a',
        width: '600px',
        confirmButtonColor: '#10b981',
        confirmButtonText: 'Got it!',
        showCloseButton: true,
        backdrop: `rgba(0,0,0,0.8)`
    });
}

function confirmRent(plotId) {
    Swal.fire({
        title: 'Rent this Plot?',
        text: "You are about to send a request to the admin to rent this plot. Once approved, you will need to sign the lease contract.",
        icon: 'question',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Send Request',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('rent-form-' + plotId).submit();
        }
    });
}
</script>

<style>
    .glass-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.3);
    }
</style>
@endsection
