<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    // $table->string('name');
    // $table->string('model');
    // $table->string('brand');
    // $table->string('chassis_number');
    // $table->string('made_year');
    // $table->string('reg_number');
    // $table->string('color');
    // $table->string('status');
    // $table->string('type');
    // $table->string('created_by');

    protected $fillable = [
        "model",
        "brand",
        "chassis_number",
        "made_year",
        "reg_number",
        "color",
        "status",
        "type",
        "created_by",
    ];
}
