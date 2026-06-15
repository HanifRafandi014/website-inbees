<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'gallery_category_id',
        'title',
        'description',
        'image',
        'year',
        'event_date',
        'is_featured'
    ];

    protected $casts = [
        'gallery_category_id' => 'integer',
        'year' => 'integer',
        'event_date' => 'date',
        'is_featured' => 'boolean'
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    // Scopes
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('gallery_category_id', $categoryId);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('event_date', 'desc');
    }
}