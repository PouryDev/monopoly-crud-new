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
        Schema::create('game_properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id');
            $table->foreignId('property_id');
            $table->foreignId('user_id');
            $table->integer('houses')->default(0);
            $table->boolean('is_hotel')->default(false);
            $table->boolean('mortgaged')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_properties');
    }
};
