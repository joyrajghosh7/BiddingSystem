<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // optional if you add auth later
            $table->string('bidder_name')->nullable();  // allow guest bids
            $table->string('bidder_email')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index(['item_id', 'amount']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
