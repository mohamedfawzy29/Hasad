<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PublicMarketplaceController extends Controller
{
    public function index()
    {
        $crops = Crop::where('quantity', '>', 0)->get();
        $user = Auth::user();
        $cartCount = count(session()->get('cart', []));
        return view('marketplace.index', compact('crops', 'user', 'cartCount'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'crop_id' => 'required|exists:crops,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $crop = Crop::findOrFail($request->crop_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$crop->id])) {
            $cart[$crop->id]['quantity'] += $request->quantity;
        } else {
            $cart[$crop->id] = [
                "name" => $crop->name,
                "quantity" => $request->quantity,
                "price" => $crop->price,
                "image" => $crop->image ?? '🌱'
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', "{$crop->name} added to cart!");
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('marketplace.cart', compact('cart', 'total'));
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', "Item removed from cart.");
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('plotlodger.marketplace.index')->with('error', 'Your cart is empty.');
        }

        $user = Auth::user();
        $member = $user->member;
        $totalPrice = 0;

        // Calculate total and validate stock
        foreach ($cart as $id => $details) {
            $crop = Crop::find($id);
            if (!$crop || $crop->quantity < $details['quantity']) {
                return back()->with('error', "Sorry, {$details['name']} is out of stock or quantity exceeds availability.");
            }
            $totalPrice += $details['price'] * $details['quantity'];
        }

        if ($member->cash_balance < $totalPrice) {
            return back()->with('error', 'Insufficient wallet balance. Please top up your wallet.');
        }

        try {
            DB::beginTransaction();

            // Deduct Total from wallet
            $member->decrement('cash_balance', $totalPrice);

            // Process each item
            foreach ($cart as $id => $details) {
                $crop = Crop::find($id);
                $crop->decrement('quantity', $details['quantity']);
            }

            // Create Single Unified Invoice
            $invoice = Invoice::create([
                'member_id' => $user->id,
                'amount' => $totalPrice,
                'status' => 'paid',
                'purchaseType' => 'Marketplace Order',
            ]);

            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $totalPrice,
                'status' => 'SUCCESS',
            ]);

            DB::commit();
            session()->forget('cart');
            
            return redirect()->route('plotlodger.marketplace.index')->with('success', "Order placed successfully! Total: $" . number_format($totalPrice, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred during checkout.');
        }
    }
}
