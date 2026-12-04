<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->foreignId('branch_id')
                ->constrained('branches', 'id_branches')->restrictOnDelete();
            $table->foreignId('employee_id')->nullable()
                ->constrained('employees', 'id_employees')->restrictOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->string('booking_code', 20)->unique();
            $table->date('reservation_date');
            $table->time('reservation_time');
            $table->unsignedInteger('total_price');
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])
                ->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};