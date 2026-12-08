<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // membership, purchase
            $table->string('status')->default('pending'); // pending, awaiting_payment, paid, cancelled, failed
            $table->decimal('subtotal_ars', 12, 2)->default(0);
            $table->decimal('shipping_ars', 12, 2)->default(0);
            $table->decimal('total_ars', 12, 2)->default(0);
            $table->string('delivery_method')->default('none'); // none, pickup, shipping
            $table->foreignId('plant_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('membership_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
