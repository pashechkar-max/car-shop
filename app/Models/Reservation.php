<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['user_id', 'car_id', 'phone', 'status'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function car() {
        return $this->belongsTo(Car::class);
    }
}
