<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('starting_price', 12, 2);
            $table->decimal('current_price', 12, 2)->nullable(); // updated on each winning bid
            $table->decimal('buy_now_price', 12, 2)->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('status', ['draft', 'active', 'ended', 'sold'])->default('active');
            
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
