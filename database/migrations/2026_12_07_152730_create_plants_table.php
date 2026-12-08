<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // CAF-0001
            $table->string('qr_token', 64)->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name')->nullable();
            $table->string('variety')->nullable();
            $table->date('germination_date')->nullable();
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->string('photo_url')->nullable();
            $table->string('tracking_url')->nullable(); // sistema de seguimiento externo
            $table->string('tracking_code')->nullable();
            $table->string('status')->default('available'); // available, assigned, sold, reserved, inactive
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sold_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reserved_until')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
