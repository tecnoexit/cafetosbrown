<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider'); // bank_transfer, mercadopago, manual
            $table->string('provider_ref')->nullable();
            $table->string('status')->default('pending'); // pending, submitted, approved, rejected, cancelled
            $table->decimal('amount_ars', 12, 2)->default(0);
            $table->string('receipt_path')->nullable(); // comprobante subido
            $table->timestamp('paid_at')->nullable();
            $table->json('raw_payload')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
            $table->index('provider');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
