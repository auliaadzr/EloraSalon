<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_details', function (Blueprint $table) {
            $table->id('id_reservation_detail');
            $table->foreignId('reservation_id')
                ->constrained('reservations', 'id_reservation')->cascadeOnDelete();
            $table->foreignId('service_id')
                ->constrained('services', 'id_services')->restrictOnDelete();
            $table->unsignedInteger('service_price'); // harga saat dipesan
            $table->unsignedSmallInteger('duration'); // durasi saat dipesan (menit)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_details');
    }
};