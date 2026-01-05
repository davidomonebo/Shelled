<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['name' => 'Pending', 'color' => 'yellow', 'number' => 1],
            ['name' => 'Paid', 'color' => 'green', 'number' => 2],
            ['name' => 'Processing', 'color' => 'blue', 'number' => 3],
            ['name' => 'Shipped', 'color' => 'purple', 'number' => 4],
            ['name' => 'Delivered', 'color' => 'green', 'number' => 5],
            ['name' => 'Cancelled', 'color' => 'red', 'number' => -1],
        ];

        foreach ($statuses as $status) {
            OrderStatus::create($status);
        }
    }
}
