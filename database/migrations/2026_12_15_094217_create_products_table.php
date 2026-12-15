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
    Schema::create('products', function (Blueprint $table) {$table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');$table->string('title');
        $table->string('category');$table->string('condition_grade');
        $table->integer('condition_score')->default(95);$table->text('condition_notes');
        $table->bigInteger('price');$table->bigInteger('retail_price')->nullable();
        $table->string('city');$table->string('image_path')->nullable();
        $table->enum('status', ['available', 'sold'])->default('available');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
