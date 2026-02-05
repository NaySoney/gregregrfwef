<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusStation extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'region_id', 'city', 'address'];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function departureRoutes()
    {
        return $this->hasMany(Route::class, 'departure_station_id');
    }

    public function arrivalRoutes()
    {
        return $this->hasMany(Route::class, 'arrival_station_id');
    }

    // database/migrations/xxxx_create_bus_stations_table.php
public function up()
{
    Schema::create('bus_stations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('city');
        $table->string('address')->nullable();
        $table->string('phone')->nullable();
        $table->string('status')->default('active');
        $table->timestamps();
    });
}
}