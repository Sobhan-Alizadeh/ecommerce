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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
<<<<<<< Updated upstream
            $table->unsignedBigInteger('price', true);
            $table->unsignedInteger('discount')->nullable();
            $table->unsignedBigInteger('final_price', true);
=======
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('discount')->nullable();
            $table->unsignedBigInteger('final_price');
>>>>>>> Stashed changes
            $table->integer('stock');
            $table->integer('category_id')->nullable();
            $table->boolean('isActive');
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
