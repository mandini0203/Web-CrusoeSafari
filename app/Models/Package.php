<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'park_staff_user_id',
        'name',
        'description',
        'price',
        'duration_type',
        'duration_value',
        'max_participants',
        'features',
        'includes',
        'difficulty_level',
        'start_time',
        'end_time',
        'is_active',
        'image_path',
    ];

    protected $casts = [
        'features' => 'array',
        'includes' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function parkStaffUser()
    {
        return $this->belongsTo(User::class, 'park_staff_user_id');
    }

    public function parkStaff()
    {
        return $this->hasOneThrough(ParkStaff::class, User::class, 'id', 'user_id', 'park_staff_user_id', 'id');
    }

    public function getFormattedDurationAttribute()
    {
        return $this->duration_value . ' ' . $this->duration_type;
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rs. ' . number_format($this->price, 2);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    }