<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TollNumber extends Model
{
    protected $guarded = [];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

        public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id' , 'id');
    }

    public function assignment()
    {
        return $this->belongsTo(VehicleAssignment::class, 'assign_id', 'id');
    }
}
