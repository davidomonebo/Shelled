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
        Schema::create('social_media', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('type'); // social or contact
            $table->string('name'); // e.g., Facebook, Email
            $table->string('url')->nullable(); // link or email
            $table->string('icon')->nullable(); // fontawesome class
            $table->string('color')->nullable(); // hex color
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media');
    }
};
