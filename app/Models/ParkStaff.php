<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkStaff extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'park_name',
        'contact_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function packages()
    {
        return $this->hasManyThrough(Package::class, User::class, 'id', 'park_staff_user_id', 'user_id', 'id');
    }
}