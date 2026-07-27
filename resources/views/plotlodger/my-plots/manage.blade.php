@extends('layouts.app')

@section('content')
<div class="page-header" style="display: flex; align-items: center; gap: 1rem;">
    <a href="{{ route('plotlodger.my-plots.index') }}" class="btn btn-secondary btn-sm">← Back</a>
    <div>
        <h1 class="page-title">Manage Planting: Plot #{{ $plot->id }}</h1>
        <p style="color: var(--text-secondary);">Scientific planning for your garden production</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Left Column: Plot Info -->
    <div class="glass-card" style="padding: 1.5rem; border-left: 5px solid var(--accent-emerald);">
        <h3 style="color: white; margin-bottom: 1.5rem;">Plot Specifications</h3>
        
        <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase;">Location</div>
            <div style="color: white; font-weight: 600;">{{ $plot->location }}</div>
        </div>

        <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase;">Soil Quality Index</div>
            <div style="color: var(--accent-emerald); font-weight: 700;">{{ strtoupper($plot->soilHealth) }}</div>
        </div>

        <div style="background: rgba(255,255,255,0.03); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <div style="color: var(--text-secondary); font-size: 0.75rem; text-transform: uppercase;">Total Capacity</div>
            <div style="color: white; font-weight: 600;">{{ $plot->size }} m²</div>
        </div>

        <div class="alert alert-info" style="font-size: 0.85rem; border-radius: 8px;">
            ℹ️ <strong>Technical Tip:</strong> Your soil is {{ strtolower($plot->soilHealth) }}. We recommend starting with seasonal vegetables for optimal growth.
        </div>
    </div>

    <!-- Right Column: Planting Actions -->
    <div class="glass-card" style="padding: 1.5rem;">
        <h3 style="color: white; margin-bottom: 1.5rem;">Purchase & Plant Seeds</h3>
        
        <div class="seeds-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            @forelse($seeds as $seed)
            <div class="glass-card seed-card" style="padding: 1rem; text-align: center; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); transition: all 0.3s ease;">
                <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">
                    @php
                        $icons = ['Tomato' => '🍅', 'Carrot' => '🥕', 'Lettuce' => '🥬', 'Corn' => '🌽', 'Potato' => '🥔'];
                        $icon = $icons[$seed->name] ?? '🌱';
                    @endphp
                    {{ $icon }}
                </div>
                <h4 style="color: white; margin: 0;">{{ $seed->name }}</h4>
                <div style="color: var(--accent-emerald); font-weight: 700; margin: 0.5rem 0;">${{ number_format($seed->seed->price, 2) }} / pack</div>
                <p style="color: var(--text-secondary); font-size: 0.8rem; margin: 0.5rem 0;">Stock: {{ $seed->quantity }} units</p>
                
                <form action="{{ route('plotlodger.my-plots.seeds.buy') }}" method="POST" id="buy-plant-form-{{ $seed->id }}">
                    @csrf
                    <input type="hidden" name="plot_id" value="{{ $plot->id }}">
                    <input type="hidden" name="seed_id" value="{{ $seed->seed->item_id }}">
                    <div class="flex gap-2 mb-2">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $seed->quantity }}" class="form-control" style="text-align: center;">
                    </div>
                    <button type="button" onclick="confirmSeedPurchase({{ $seed->id }}, '{{ $seed->name }}', {{ $seed->seed->price }})" class="btn btn-primary btn-sm w-full">Buy & Plant</button>
                </form>
            </div>
            @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                <p style="color: var(--text-secondary);">No seeds currently available in inventory.</p>
            </div>
            @endforelse
        </div>

        <h3 style="color: white; margin-bottom: 1rem;">Recent Planting Activity</h3>
        <div style="background: rgba(0,0,0,0.2); border-radius: 12px; padding: 1.5rem;">
            @forelse($plantingActivities as $activity)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.05); {{ $loop->last ? 'border-bottom: none;' : '' }}">
                    <div>
                        <div style="color: white; font-weight: 600; margin-bottom: 0.25rem;">{{ $activity->description }}</div>
                        <div style="color: var(--text-secondary); font-size: 0.8rem;">Requested on: {{ $activity->created_at->format('M d, Y') }}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span class="badge {{ $activity->status === 'approved' ? 'badge-success' : ($activity->status === 'completed' ? 'badge-info' : 'badge-warning') }}">
                            {{ ucfirst($activity->status) }}
                        </span>
                        
                        @if($activity->status === 'approved')
                        <form action="{{ route('plotlodger.my-plots.start-planting') }}" method="POST">
                            @csrf
                            <input type="hidden" name="request_id" value="{{ $activity->id }}">
                            <button type="submit" class="btn btn-sm btn-primary" style="background: var(--accent-emerald); border: none;">Start Planting</button>
                        </form>
                        @elseif($activity->status === 'completed')
                        <form action="{{ route('plotlodger.my-plots.finish-planting') }}" method="POST">
                            @csrf
                            <input type="hidden" name="request_id" value="{{ $activity->id }}">
                            <button type="submit" class="btn btn-sm btn-success" style="background: #3b82f6; border: none;">Finish Planting</button>
                        </form>
                        @endif
                    </div>
                </div>
            @empty
                <div style="text-align: center;">
                    <p style="color: var(--text-secondary); margin: 0;">No active planting records found for this plot.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Report Issue Section -->
<div class="glass-card" style="margin-top: 2rem; padding: 1.5rem; border-left: 5px solid #f59e0b;">
    <h3 style="color: white; margin-bottom: 1rem;">🔍 Report Plot Issue</h3>
    <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">If you notice any problems with your plot, notify the Agricultural Engineer for inspection.</p>
    
    <form action="{{ route('plotlodger.my-plots.request-inspection') }}" method="POST" id="inspection-form">
        @csrf
        <input type="hidden" name="plot_id" value="{{ $plot->id }}">
        
        <div class="form-group">
            <label class="form-label">Issue Description</label>
            <textarea name="description" class="form-control" placeholder="Describe the problem (e.g., soil discoloration, pest damage, drainage issue, etc.)" rows="4" required></textarea>
        </div>
        
        <button type="button" onclick="confirmInspectionRequest()" class="btn btn-warning">Request Inspection</button>
    </form>
</div>

<style>
.seed-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent-emerald) !important;
    background: rgba(16, 185, 129, 0.05) !important;
}
</style>
@section('scripts')
<script>
function confirmInspectionRequest() {
    Swal.fire({
        title: 'Request Plot Inspection?',
        text: 'The Agricultural Engineer will review your plot and provide recommendations.',
        icon: 'info',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, request inspection',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('inspection-form').submit();
        }
    });
}

function confirmSeedPurchase(id, name, price) {
    const qty = document.querySelector(`#buy-plant-form-${id} input[name="quantity"]`).value;
    const total = (qty * price).toFixed(2);

    Swal.fire({
        title: 'Confirm Purchase & Planting',
        html: `You are about to buy <b>${qty} units</b> of <b>${name}</b> seeds.<br><br>Total Cost: <b style="color: #10b981">$${total}</b>`,
        icon: 'shopping-cart',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Confirm & Plant',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`buy-plant-form-${id}`).submit();
        }
    });
}
</script>
@endsection
@endsection
