@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tools Library</h1>
    <p style="color: var(--text-secondary);">Browse available tools and request to borrow them from the inventory</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
    @forelse($tools as $tool)
    <div class="glass-card" style="display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <h3 style="color: white; font-weight: 600; margin: 0; font-size: 1.2rem;">
                    {{ $tool->inventoryItem->name }}
                </h3>
                <span class="badge badge-success">{{ $tool->inventoryItem->quantity }} Available</span>
            </div>
            
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.9rem;">
                Tool ID: #{{ $tool->item_id }}
            </p>

            <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <span style="color: var(--text-secondary); font-size: 0.85rem;">Rental Rate</span>
                    <span style="color: white; font-weight: 600;">${{ number_format($tool->pricePerHour, 2) }} / hour</span>
                </div>
            </div>
        </div>

        <button onclick="openBorrowModal({{ $tool->item_id }}, '{{ $tool->inventoryItem->name }}', {{ $tool->pricePerHour }}, {{ $tool->inventoryItem->quantity }})" class="btn btn-primary" style="width: 100%;">
            Request to Borrow
        </button>
    </div>
    @empty
    <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🛠️</div>
        <h3 style="color: white; margin-bottom: 0.5rem;">No Tools Available</h3>
        <p style="color: var(--text-secondary); max-width: 400px; margin: 0 auto;">Currently there are no tools available to lend. Please check back later or contact the inventory manager.</p>
    </div>
    @endforelse
</div>

<!-- Borrow Modal -->
<div id="borrowModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="glass-card" style="width: 100%; max-width: 400px; padding: 2rem;">
        <h3 style="color: white; margin-bottom: 1.5rem;" id="modalTitle">Borrow Tool</h3>
        <form id="borrowForm" method="POST" action="{{ route('plotlodger.tools.request') }}">
            @csrf
            <input type="hidden" name="tool_id" id="modalToolId">
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="display: block; color: var(--text-secondary); margin-bottom: 0.5rem;">Quantity (Max: <span id="maxQuantityLabel"></span>)</label>
                <input type="number" name="quantity" id="borrowQuantity" class="form-control" style="width: 100%;" min="1" value="1" oninput="calculateTotal()" required>
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display: block; color: var(--text-secondary); margin-bottom: 0.5rem;">Number of Hours Needed</label>
                <input type="number" name="hours" id="borrowHours" class="form-control" style="width: 100%;" min="1" max="72" value="1" oninput="calculateTotal()" required>
                <div style="margin-top: 0.5rem; font-size: 0.85rem; color: var(--text-secondary);">
                    Estimated Cost: <strong style="color: var(--accent-emerald);" id="estimatedCost">$0.00</strong>
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="closeBorrowModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Send Request</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
let currentRate = 0;

function openBorrowModal(toolId, toolName, pricePerHour, maxQty) {
    document.getElementById('borrowModal').style.display = 'flex';
    document.getElementById('modalTitle').innerText = 'Borrow ' + toolName;
    document.getElementById('modalToolId').value = toolId;
    
    document.getElementById('maxQuantityLabel').innerText = maxQty;
    document.getElementById('borrowQuantity').max = maxQty;
    document.getElementById('borrowQuantity').value = 1;
    
    currentRate = pricePerHour;
    calculateTotal();
}

function closeBorrowModal() {
    document.getElementById('borrowModal').style.display = 'none';
}

function calculateTotal() {
    const hours = document.getElementById('borrowHours').value || 0;
    const qty = document.getElementById('borrowQuantity').value || 0;
    const total = hours * qty * currentRate;
    document.getElementById('estimatedCost').innerText = '$' + total.toFixed(2);
}
</script>
@endsection
