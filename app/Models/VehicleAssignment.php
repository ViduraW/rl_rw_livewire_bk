<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleAssignment extends Model
{
    protected $guarded = [];

    protected $casts = [
    'out_damage_images' => 'array',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

        public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id' , 'id');
    }

    public function agreement()
    {
        return $this->belongsTo(Agreement::class);
    }
}
