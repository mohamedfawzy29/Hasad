@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">Shopping Cart</h1>
    <p style="color: var(--text-secondary);">Review your items before placing the order</p>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
    <!-- Cart Items -->
    <div class="glass-card">
        @if(count($cart) > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $details)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <span style="font-size: 1.5rem;">{{ $details['image'] }}</span>
                            <span style="color: white; font-weight: 600;">{{ $details['name'] }}</span>
                        </div>
                    </td>
                    <td style="color: var(--text-secondary);">${{ number_format($details['price'], 2) }}</td>
                    <td style="color: white;">{{ $details['quantity'] }}</td>
                    <td style="color: var(--accent-emerald); font-weight: 700;">${{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                    <td>
                        <form action="{{ route('plotlodger.marketplace.cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 0.25rem 0.5rem;">Remove</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1.5rem; text-align: right;">
            <a href="{{ route('plotlodger.marketplace.index') }}" class="btn btn-secondary">← Continue Shopping</a>
        </div>
        @else
        <div style="text-align: center; padding: 4rem;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🛒</div>
            <h3 style="color: white;">Your cart is empty</h3>
            <p style="color: var(--text-secondary);">Add some fresh crops to get started!</p>
            <a href="{{ route('plotlodger.marketplace.index') }}" class="btn btn-primary mt-4">Go to Store</a>
        </div>
        @endif
    </div>

    <!-- Order Summary -->
    <div class="glass-card" style="position: sticky; top: 2rem;">
        <h3 style="color: white; margin-bottom: 1.5rem;">Order Summary</h3>
        
        <div class="flex justify-between mb-2" style="color: var(--text-secondary);">
            <span>Subtotal</span>
            <span>${{ number_format($total, 2) }}</span>
        </div>
        <div class="flex justify-between mb-4" style="color: var(--text-secondary);">
            <span>Shipping</span>
            <span style="color: var(--accent-emerald);">FREE</span>
        </div>
        
        <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.1); margin: 1rem 0;">
        
        <div class="flex justify-between mb-6">
            <span style="color: white; font-weight: 700;">Total</span>
            <span style="color: var(--accent-emerald); font-size: 1.5rem; font-weight: 800;">${{ number_format($total, 2) }}</span>
        </div>

        <div style="background: rgba(16, 185, 129, 0.05); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border: 1px solid rgba(16, 185, 129, 0.2);">
            <div style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.25rem;">Wallet Balance</div>
            <div style="color: white; font-weight: 700;">${{ number_format(auth()->user()->member->cash_balance, 2) }}</div>
        </div>

        @if(auth()->user()->member->cash_balance >= $total && count($cart) > 0)
            <form action="{{ route('plotlodger.marketplace.checkout') }}" method="POST" id="checkout-form">
                @csrf
                <button type="button" onclick="confirmCheckout()" class="btn btn-primary w-full" style="padding: 1rem; font-size: 1.1rem; font-weight: 700;">
                    Place Order Now
                </button>
            </form>
        @elseif(count($cart) > 0)
            <div style="color: #ef4444; font-size: 0.85rem; margin-bottom: 1rem; text-align: center;">
                ⚠️ Insufficient balance to place order.
            </div>
            <a href="{{ route('plotlodger.invoices.index') }}" class="btn btn-secondary w-full">Top Up Wallet</a>
        @endif
    </div>
</div>

@section('scripts')
<script>
function confirmCheckout() {
    Swal.fire({
        title: 'Confirm Your Order',
        text: "The total amount will be deducted from your wallet balance.",
        icon: 'question',
        showCancelButton: true,
        background: '#1a1a1a',
        color: '#ffffff',
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#334155',
        confirmButtonText: 'Yes, Place Order',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('checkout-form').submit();
        }
    });
}
</script>
@endsection
@endsection
