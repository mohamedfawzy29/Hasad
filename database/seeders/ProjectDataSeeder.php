<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use App\Models\Volunteer;
use App\Models\PlotLodger;
use App\Models\Manager;
use App\Models\InventoryManager;
use App\Models\MarketplaceManager;
use App\Models\AgriculturalEngineer;
use App\Models\Plot;
use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\Marketplace;
use Illuminate\Support\Facades\Hash;

class ProjectDataSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. CREATE ONE USER PER TYPE ---

        // ADMIN
        $admin = User::updateOrCreate(
            ['email' => 'admin@ecogarden.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        // VOLUNTEER (is a Member)
        $volUser = User::updateOrCreate(
            ['email' => 'volunteer@ecogarden.com'],
            ['name' => 'John Volunteer', 'password' => Hash::make('password'), 'role' => 'member']
        );
        $volMember = Member::updateOrCreate(['user_id' => $volUser->id], ['number_of_plots' => 0, 'cash_balance' => 50.00]);
        Volunteer::updateOrCreate(['member_id' => $volMember->user_id], ['hoursWorked' => 10]);

        // PLOT LODGER (is a Member)
        $lodgerUser = User::updateOrCreate(
            ['email' => 'lodger@ecogarden.com'],
            ['name' => 'Alice Lodger', 'password' => Hash::make('password'), 'role' => 'member']
        );
        $lodgerMember = Member::updateOrCreate(['user_id' => $lodgerUser->id], ['number_of_plots' => 1, 'cash_balance' => 100.00]);
        PlotLodger::updateOrCreate(['member_id' => $lodgerMember->user_id]);

        // INVENTORY MANAGER
        $invUser = User::updateOrCreate(
            ['email' => 'inventory@ecogarden.com'],
            ['name' => 'Bob Inventory', 'password' => Hash::make('password'), 'role' => 'manager']
        );
        Manager::updateOrCreate(['user_id' => $invUser->id], ['specialty' => 'Inventory Manager']);
        InventoryManager::updateOrCreate(['manager_id' => $invUser->id]);

        // MARKETPLACE MANAGER
        $marketUser = User::updateOrCreate(
            ['email' => 'market@ecogarden.com'],
            ['name' => 'Sarah Market', 'password' => Hash::make('password'), 'role' => 'manager']
        );
        Manager::updateOrCreate(['user_id' => $marketUser->id], ['specialty' => 'Marketplace Manager']);
        MarketplaceManager::updateOrCreate(['manager_id' => $marketUser->id]);

        // AGRICULTURAL ENGINEER
        $engUser = User::updateOrCreate(
            ['email' => 'engineer@ecogarden.com'],
            ['name' => 'Dr. Mike Engineer', 'password' => Hash::make('password'), 'role' => 'manager']
        );
        Manager::updateOrCreate(['user_id' => $engUser->id], ['specialty' => 'Agricultural Engineer']);
        AgriculturalEngineer::updateOrCreate(['manager_id' => $engUser->id]);

        // --- 2. SEED SYSTEM DATA ---

        // Plots
        $plots = [
            ['admin_id' => $admin->id, 'size' => 50, 'type' => 'Vegetable Garden', 'location' => 'North-A1', 'soilHealth' => 'Excellent', 'status' => 'available', 'description' => 'Great for tomatoes.'],
            ['admin_id' => $admin->id, 'size' => 100, 'type' => 'Fruit Orchard', 'location' => 'East-B4', 'soilHealth' => 'Good', 'status' => 'available', 'description' => 'Large area for trees.'],
        ];
        foreach ($plots as $p) { Plot::updateOrCreate(['location' => $p['location']], $p); }

        // Inventory
        $inventory = Inventory::firstOrCreate(['manager_id' => $invUser->id]);
        $tools = [
            ['inventory_id' => $inventory->id, 'name' => 'Steel Shovel', 'quantity' => 10, 'status' => 'available'],
            ['inventory_id' => $inventory->id, 'name' => 'Power Tiller', 'quantity' => 2, 'status' => 'available'],
        ];
        foreach ($tools as $t) { InventoryItem::updateOrCreate(['name' => $t['name']], $t); }

        // Marketplace
        $items = [
            ['admin_id' => $marketUser->id, 'name' => 'Organic Seeds Pack', 'price' => 12.00, 'quantity' => 50, 'description' => 'Mixed vegetable seeds.'],
            ['admin_id' => $marketUser->id, 'name' => 'Natural Compost', 'price' => 8.50, 'quantity' => 100, 'description' => 'High quality compost.'],
        ];
        foreach ($items as $i) { Marketplace::updateOrCreate(['name' => $i['name']], $i); }
    }
}
