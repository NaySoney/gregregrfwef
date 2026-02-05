<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->nullable()->constrained('routes')->nullOnDelete();
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->foreignId('bus_id')->nullable()->constrained('buses')->nullOnDelete();
            $table->decimal('price', 10, 2);
            $table->integer('available_seats')->default(0);
            $table->string('operating_days')->default('daily');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('schedules');
    }
};