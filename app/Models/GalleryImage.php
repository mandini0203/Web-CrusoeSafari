<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'category',
        'uploaded_by',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Accessors
    public function getImageUrlAttribute()
    {
        return Storage::url($this->image_path);
    }

    public function getCategoryBadgeAttribute()
    {
        $colors = [
            'wildlife' => 'bg-green-100 text-green-800 border-green-300',
            'safari' => 'bg-orange-100 text-orange-800 border-orange-300',
            'nature' => 'bg-blue-100 text-blue-800 border-blue-300',
            'park' => 'bg-purple-100 text-purple-800 border-purple-300',
        ];

        return $colors[$this->category] ?? 'bg-gray-100 text-gray-800 border-gray-300';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Helper methods
    public static function getCategories()
    {
        return [
            'wildlife' => 'Wildlife',
            'safari' => 'Safari Tours',
            'nature' => 'Nature & Landscape',
            'park' => 'Park Facilities',
        ];
    }
}