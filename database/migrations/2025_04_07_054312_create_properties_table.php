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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('color_group');
            $table->integer('price');
            $table->integer('rent');
            $table->integer('monopoly_rent');
            $table->integer('rent_per_house');
            $table->integer('hotel_rent');
            $table->integer('house_price');
            $table->integer('hotel_price');
            $table->integer('mortgage_value');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
