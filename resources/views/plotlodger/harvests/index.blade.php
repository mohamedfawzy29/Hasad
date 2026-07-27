@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">My Harvests</h1>
    <p style="color: var(--text-secondary);">Manage and sell your harvested crops to the marketplace</p>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Crop Name</th>
                    <th>Quality</th>
                    <th>Available Quantity</th>
                    <th>Harvest Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($harvests as $harvest)
                <tr>
                    <td>
                        <div style="font-weight: 600; color: white;">
                            @php
                                $icons = ['Tomato' => '🍅', 'Carrot' => '🥕', 'Lettuce' => '🥬', 'Corn' => '🌽', 'Potato' => '🥔'];
                                $icon = $icons[$harvest->name] ?? '🌱';
                            @endphp
                            {{ $icon }} {{ $harvest->name }}
                        </div>
                    </td>
                    <td><span class="badge badge-success">{{ $harvest->quality }}</span></td>
                    <td>{{ $harvest->quantity }} units</td>
                    <td>{{ $harvest->created_at->format('M d, Y') }}</td>
                    <td>
                        <button onclick="openSellModal({{ $harvest->id }}, '{{ $harvest->name }}', {{ $harvest->quantity }})" class="btn btn-sm btn-primary">Sell to Marketplace</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        No harvested crops available. Start planting seeds in your plots to get harvests!
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Sell Modal -->
<div id="sellModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; padding: 2rem;">
        <h3 style="color: white; margin-bottom: 1.5rem;" id="modalTitle">Sell Crop</h3>
        <form id="sellForm" method="POST" action="">
            @csrf
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="display: block; color: var(--text-secondary); margin-bottom: 0.5rem;">Quantity to Sell (Max: <span id="maxQuantity"></span>)</label>
                <input type="number" name="quantity" id="sellQuantity" class="form-control" style="width: 100%;" min="1" required>
            </div>
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--text-secondary); margin-bottom: 0.5rem;">Price per Unit ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" style="width: 100%;" min="0.01" value="5.00" required>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeSellModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background: var(--accent-emerald); border-color: var(--accent-emerald);">Confirm Sale</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openSellModal(id, name, maxQuantity) {
    document.getElementById('sellModal').style.display = 'flex';
    document.getElementById('modalTitle').innerText = 'Sell ' + name;
    document.getElementById('maxQuantity').innerText = maxQuantity;
    document.getElementById('sellQuantity').max = maxQuantity;
    document.getElementById('sellQuantity').value = maxQuantity;
    
    // Update form action dynamically
    let actionUrl = "{{ url('plot-lodger/harvests') }}/" + id + "/sell";
    document.getElementById('sellForm').action = actionUrl;
}

function closeSellModal() {
    document.getElementById('sellModal').style.display = 'none';
}
</script>
@endsection
