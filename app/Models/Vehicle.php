<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $guarded = [];
    // protected $fillable = [
    //     "model",
    //     "brand",
    //     "chassis_number",
    //     "made_year",
    //     "reg_number",
    //     "color",
    //     "status",
    //     "type",
    //     "created_by",
    // ];

    public function vehicle_assignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    public function agreements()
    {
        return $this->hasMany(Agreement::class);
    }
}
