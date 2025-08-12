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
        'cancelled_at',
        'cancellation_reason',
        'staff_notes',
        'updated_by_staff',
        'status_updated_at',
    ];

    protected $casts = [
        'additional_services' => 'array',
        'booking_date' => 'date',
        'preferred_time' => 'datetime:H:i',
        'payment_date' => 'datetime',
        'cancelled_at' => 'datetime',
        'status_updated_at' => 'datetime',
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

    public function updatedByStaff()
    {
        return $this->belongsTo(User::class, 'updated_by_staff');
    }

    // Helper Methods
    public function getFormattedTotalAttribute()
    {
        return 'Rs. ' . number_format($this->total_amount, 2);
    }

    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'confirmed' => 'bg-green-100 text-green-800 border-green-300',
            'completed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'cancelled' => 'bg-red-100 text-red-800 border-red-300',
        ];

        return $colors[$this->status] ?? 'bg-gray-100 text-gray-800 border-gray-300';
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
            'paid' => 'bg-green-100 text-green-800 border-green-300',
            'failed' => 'bg-red-100 text-red-800 border-red-300',
            'refund_pending' => 'bg-orange-100 text-orange-800 border-orange-300',
            'refunded' => 'bg-gray-100 text-gray-800 border-gray-300',
        ];

        return $colors[$this->payment_status] ?? 'bg-gray-100 text-gray-800 border-gray-300';
    }

    public function getCanBeCancelledAttribute()
    {
        // Can be cancelled if:
        // 1. Not completed
        // 2. Not already cancelled
        // 3. Booking date is in the future (if paid) or any time (if not paid)
        if ($this->status === 'completed' || $this->status === 'cancelled') {
            return false;
        }

        if ($this->payment_status === 'paid' && $this->booking_date->isPast()) {
            return false;
        }

        return true;
    }

    public function getDaysUntilBookingAttribute()
    {
        return $this->booking_date->diffInDays(now(), false);
    }

    public function getFormattedBookingDateAttribute()
    {
        return $this->booking_date->format('l, F j, Y');
    }

    public function getFormattedPreferredTimeAttribute()
    {
        return $this->preferred_time ? Carbon::parse($this->preferred_time)->format('g:i A') : null;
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

    // Scope for filtering
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPaymentStatus($query, $paymentStatus)
    {
        return $query->where('payment_status', $paymentStatus);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('booking_date', '>=', now()->toDateString());
    }

    public function scopePast($query)
    {
        return $query->where('booking_date', '<', now()->toDateString());
    }
}