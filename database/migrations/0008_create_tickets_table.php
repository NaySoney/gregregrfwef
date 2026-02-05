<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('ticket_number')->unique();
            $table->string('passenger_name');
            $table->string('passenger_passport');
            $table->integer('seat_number');
            $table->enum('tariff', ['adult', 'child', 'student', 'pensioner'])->default('adult');
            $table->decimal('price', 10, 2);
            $table->string('route_from');
            $table->string('route_to');
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->enum('status', ['active', 'used', 'cancelled'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};