<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_logistics', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('provider')->default('gig');
            $table->string('provider_reference')->nullable()->index();
            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'delivered', 'failed', 'cancelled']);
            $table->json('status_details')->nullable();
            $table->timestamp('pickup_initiated_at')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->timestamp('actual_delivery')->nullable();
            $table->string('tracking_url')->nullable();
            $table->json('api_raw_response')->nullable();
            $table->timestamp('last_sync_at')->nullable();
            $table->integer('sync_attempts')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_logistics');
    }
};
