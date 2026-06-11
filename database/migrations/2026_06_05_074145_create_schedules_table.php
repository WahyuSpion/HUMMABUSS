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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bus_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('route_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->date('tanggal');
            $table->time('jam_berangkat');
            $table->time('jam_tiba');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};