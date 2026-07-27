<?php

namespace App\Services;

use App\Models\Crop;
use App\Models\Harvest;
use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\Marketplace;
use App\Models\MarketplaceManager;
use App\Models\MarketplaceReport;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Request as UserRequest;
use App\Models\Seed;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarketplaceService
{
    /**
     * Handle the purchase of seeds by a member.
     */
    public function purchaseSeeds(User $user, Seed $seed, int $quantity, int $plotId): void
    {
        $member = $user->member;
        $totalPrice = $seed->price * $quantity;

        if ($seed->inventoryItem->quantity < $quantity) {
            throw new \Exception('Not enough seeds in stock.');
        }

        if ($member->cash_balance < $totalPrice) {
            throw new \Exception('Insufficient wallet balance. Please top up your wallet.');
        }

        DB::transaction(function () use ($user, $member, $seed, $quantity, $plotId, $totalPrice) {
            // 1. Deduct from wallet
            $member->decrement('cash_balance', $totalPrice);

            // 2. Deduct from inventory
            $seed->inventoryItem->decrement('quantity', $quantity);

            // 3. Create Paid Invoice
            $invoice = Invoice::create([
                'member_id' => $user->id,
                'amount' => $totalPrice,
                'status' => 'paid',
                'purchaseType' => 'Seed Purchase',
            ]);

            // 4. Create Payment Record
            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $totalPrice,
                'status' => 'SUCCESS',
            ]);

            // 5. Create Planting Request automatically
            UserRequest::create([
                'user_id' => $user->id,
                'type' => 'Planting Request',
                'status' => 'pending',
                'description' => "Order #{$invoice->id}: Purchased and requested to plant {$quantity} units of {$seed->inventoryItem->name} in Plot #{$plotId}",
                'date' => now()->toDateString(),
            ]);
        });
    }

    /**
     * Handle selling harvested crops back to the marketplace.
     */
    public function sellHarvest(User $user, Harvest $harvest, int $quantity, float $price): void
    {
        if ($harvest->member_id !== $user->id) {
            throw new \Exception('Unauthorized action.');
        }

        if ($harvest->quantity < $quantity) {
            throw new \Exception('Not enough harvest quantity available.');
        }

        DB::transaction(function () use ($user, $harvest, $quantity, $price) {
            $totalEarned = $quantity * $price;

            // 1. Add to marketplace
            $marketplace = Marketplace::firstOrCreate();

            Crop::create([
                'marketplace_id' => $marketplace->id,
                'name' => $harvest->name,
                'quantity' => $quantity,
                'quality' => $harvest->quality,
                'price' => $price,
                'description' => "Freshly harvested and sold by a plot lodger.",
            ]);

            // 2. Decrement harvest quantity
            $harvest->decrement('quantity', $quantity);

            // 3. Add money to wallet
            $member = $user->member;
            $member->increment('cash_balance', $totalEarned);

            // 4. Create Marketplace Report for the Admin
            $marketplaceManager = MarketplaceManager::first();
            $senderId = $marketplaceManager ? $marketplaceManager->manager_id : $user->id;

            $report = Report::create([
                'sender_id' => $senderId,
                'type' => 'Marketplace Sale Alert',
                'description' => "NEW SALE: A plot lodger (User ID: {$user->id}) has sold {$quantity} unit(s) of '{$harvest->name}' to the marketplace. Selling Price: $" . number_format($price, 2) . " per unit. Total Transaction Value: $" . number_format($totalEarned, 2),
                'date' => now(),
            ]);

            MarketplaceReport::create([
                'report_id' => $report->id,
                'transactionCount' => 1,
                'totalSales' => $totalEarned,
            ]);
        });
    }
}
