<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('orders', function (Blueprint $table) {$table->id();
        $table->string('invoice_code')->unique();$table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('product_id')->constrained()->onDelete('cascade');$table->bigInteger('total_paid');
        $table->string('status')->default('paid');$table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
