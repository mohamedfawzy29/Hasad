@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Community Marketplace</h1>
    <p style="color: var(--text-secondary);">Fresh crops harvested directly from our community garden</p>
</div>

@if(auth()->user()->role === 'member' && auth()->user()->member)
<!-- Wallet Summary -->
<div class="glass-card" style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; padding: 1.5rem; border-left: 5px solid var(--accent-emerald);">
    <div class="flex items-center gap-4">
        <div style="background: rgba(16, 185, 129, 0.1); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">💰</div>
        <div>
            <div style="color: var(--text-secondary); font-size: 0.85rem;">Your Balance</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: white;">${{ number_format(auth()->user()->member->cash_balance, 2) }}</div>
        </div>
    </div>
    <div class="flex items-center gap-4">
        <a href="{{ route('plotlodger.marketplace.cart') }}" class="btn btn-secondary" style="position: relative; display: flex; align-items: center; gap: 0.5rem;">
            🛒 View Cart 
            @if($cartCount > 0)
                <span style="position: absolute; top: -10px; right: -10px; background: var(--accent-emerald); color: white; border-radius: 50%; width: 22px; height: 22px; font-size: 0.75rem; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 2px solid #1a1a1a;">
                    {{ $cartCount }}
                </span>
            @endif
        </a>
    </div>
</div>
@endif

<div class="crops-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
    @forelse($crops as $crop)
    <div class="glass-card crop-card" style="padding: 0; overflow: hidden; transition: transform 0.3s ease;">
        <!-- Crop Image Placeholder -->
        <div style="height: 180px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(59, 130, 246, 0.1)); display: flex; align-items: center; justify-content: center; font-size: 4rem;">
            @php
                $icons = ['Tomato' => '🍅', 'Carrot' => '🥕', 'Lettuce' => '🥬', 'Corn' => '🌽', 'Potato' => '🥔', 'Strawberry' => '🍓'];
                $icon = $icons[$crop->name] ?? '🌱';
            @endphp
            {{ $icon }}
        </div>

        <div style="padding: 1.5rem;">
            <div class="flex justify-between items-start mb-2">
                <h3 style="color: white; margin: 0;">{{ $crop->name }}</h3>
                <span class="badge badge-success">${{ number_format($crop->price, 2) }} / unit</span>
            </div>
            
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 1.5rem; min-height: 3rem;">
                {{ $crop->description ?? 'Freshly harvested ' . strtolower($crop->name) . ' with ' . $crop->quality . ' quality.' }}
            </p>

            <div class="flex justify-between items-center mb-4" style="background: rgba(255,255,255,0.03); padding: 0.75rem; border-radius: 8px;">
                <span style="color: var(--text-secondary); font-size: 0.85rem;">Stock Available:</span>
                <span style="color: white; font-weight: 700;">{{ $crop->quantity }} units</span>
            </div>

            @if(auth()->user()->role === 'member' && auth()->user()->member)
            <form id="add-to-cart-form-{{ $crop->id }}" action="{{ route('plotlodger.marketplace.cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="crop_id" value="{{ $crop->id }}">
                <div class="flex gap-2">
                    <input type="number" name="quantity" value="1" min="1" max="{{ $crop->quantity }}" class="form-control" style="width: 80px; text-align: center;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        Add to Cart
                    </button>
                </div>
            </form>
            @else
            <div style="text-align: center; color: var(--text-secondary); font-size: 0.85rem; padding: 0.5rem; background: rgba(255,255,255,0.05); border-radius: 8px;">
                View Only (Admins/Managers)
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🍃</div>
        <h3 style="color: white;">The store is currently empty.</h3>
        <p style="color: var(--text-secondary);">Check back later for fresh harvests!</p>
    </div>
    @endforelse
</div>

@section('scripts')
<script>
function confirmPurchase(id, name, price) {
    const qty = document.querySelector(`#purchase-form-${id} input[name="quantity"]`).value;
    const total = (qty * price).toFixed(2);

    Swal.fire({
        title: `Confirm Purchase`,
        html: `Are you sure you want to buy <b>${qty} units</b> of <b>${name}</b>?<br><br>Total Cost: <b style="color: #10b981">$${total}</b>`,
        icon: 'shopping-cart',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Buy Now',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`purchase-form-${id}`).submit();
        }
    });
}
</script>
@endsection

<style>
.crop-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent-emerald) !important;
    box-shadow: 0 10px 30px -10px rgba(16, 185, 129, 0.2);
}
</style>
@endsection
