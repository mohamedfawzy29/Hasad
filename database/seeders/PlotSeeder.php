<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plot;
use App\Models\User;

class PlotSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $adminId = $admin ? $admin->id : 1;

        $plots = [
            [
                'admin_id' => $adminId,
                'size' => 50,
                'type' => 'Vegetable Garden',
                'description' => 'Ideal for organic vegetables. Features full sun exposure and an automated drip irrigation system.',
                'location' => 'North Zone - A1',
                'soilHealth' => 'Excellent',
                'status' => 'available',
            ],
            [
                'admin_id' => $adminId,
                'size' => 75,
                'type' => 'Fruit Orchard',
                'description' => 'A spacious area suitable for fruit trees. Previously used for apple and citrus cultivation.',
                'location' => 'East Zone - B4',
                'soilHealth' => 'Good',
                'status' => 'available',
            ],
            [
                'admin_id' => $adminId,
                'size' => 40,
                'type' => 'Flower Bed',
                'description' => 'Perfect for ornamental flowers. Protected from strong winds with premium loamy soil.',
                'location' => 'South Zone - C2',
                'soilHealth' => 'Fair',
                'status' => 'available',
            ],
            [
                'admin_id' => $adminId,
                'size' => 100,
                'type' => 'Community Plot',
                'description' => 'Our largest available space. Great for collective projects or large-scale farming.',
                'location' => 'West Zone - D9',
                'soilHealth' => 'Excellent',
                'status' => 'available',
            ],
        ];

        foreach ($plots as $plotData) {
            Plot::create($plotData);
        }
    }
}
