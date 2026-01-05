<?php

namespace App\Console\Commands;

use App\Models\CartItem;
use Illuminate\Console\Command;

class SyncCartItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cart:sync {--remove-invalid : Remove cart items where quantity exceeds stock}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync cart items to handle stock changes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Syncing cart items...');

        // Find cart items where quantity > current stock
        $invalidCartItems = CartItem::with('product')
            ->whereColumn('quantity', '>', 'product.stock')
            ->get();

        if ($invalidCartItems->isEmpty()) {
            $this->info('No invalid cart items found.');
            return;
        }

        $this->table(
            ['ID', 'Product', 'User ID', 'Cart Qty', 'Stock'],
            $invalidCartItems->map(function ($item) {
                return [
                    $item->id,
                    $item->product->name,
                    $item->user_id,
                    $item->quantity,
                    $item->product->stock,
                ];
            })
        );

        if ($this->option('remove-invalid') || $this->confirm('Remove these invalid cart items?')) {
            $count = $invalidCartItems->count();
            CartItem::whereIn('id', $invalidCartItems->pluck('id'))->delete();
            $this->info("Removed {$count} invalid cart items.");
        } else {
            $this->info('Cart items not removed. You can run this command with --remove-invalid to auto-remove.');
        }
    }
}
