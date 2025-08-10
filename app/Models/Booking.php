<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_reference',
        'customer_user_id',
        'package_id',
        'number_of_participants',
        'booking_date',
        'preferred_time',
        'special_requirements',
        'additional_services',
        'base_price',
        'additional_services_cost',
        'tax_amount',
        'total_amount',
        'contact_name',
        'contact_email',
        'contact_phone',
        'contact_address',
        'status',
        'payment_status',
        'payment_method',
        'payment_reference',
        'payment_date',
    ];

    protected $casts = [
        'additional_services' => 'array',
        'booking_date' => 'date',
        'preferred_time' => 'datetime:H:i',
        'payment_date' => 'datetime',
        'base_price' => 'decimal:2',
        'additional_services_cost' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_user_id');
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function paymentTransactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    // Helper Methods
    public function getFormattedTotalAttribute()
    {
        return 'Rs. ' . number_format($this->total_amount, 2);
    }

    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800',
            'confirmed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'completed' => 'bg-blue-100 text-blue-800',
        ];

        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    // Generate unique booking reference
    public static function generateBookingReference()
    {
        do {
            $reference = 'CS' . date('Y') . strtoupper(substr(uniqid(), -6));
        } while (self::where('booking_reference', $reference)->exists());

        return $reference;
    }

    // Calculate totals - method for backward compatibility
    public function calculateTotals()
    {
        $this->base_price = $this->package->price * $this->number_of_participants;
        $this->tax_amount = $this->base_price * 0.1; // 10% tax
        $this->total_amount = $this->base_price + $this->additional_services_cost + $this->tax_amount;
        
        return $this;
    }
}