<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'engine_volume',
        'release_date',
        'color',
        'price',
        'status',
        'description'
    ];

    public function reservations() {
       return $this->hasMany(Reservation::class);
    }
}
