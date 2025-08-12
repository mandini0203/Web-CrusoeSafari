<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function customer()
    {
        return $this->hasOne(Customer::class);
    }

    public function parkStaff()
    {
        return $this->hasOne(ParkStaff::class);
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    public function isParkStaff()
    {
        return $this->role === 'park_staff';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'park_staff_user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'customer_user_id');
    }

    public function galleryImages()
    {
        return $this->hasMany(GalleryImage::class, 'uploaded_by');
    }

}