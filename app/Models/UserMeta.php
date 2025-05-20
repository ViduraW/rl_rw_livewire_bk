<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserMeta extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'phone_number',
        'address',
        'license_number',
        'license_expiry',
        'position',
        'hired_date',
        'super_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
