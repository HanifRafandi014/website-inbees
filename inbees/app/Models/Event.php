<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'location',
        'start_date',
        'end_date',
        'max_participants',
        'is_registration_open',
        'is_published'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_registration_open' => 'boolean',
        'is_published' => 'boolean',
        'max_participants' => 'integer'
    ];

    // Relationships
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
            }
        });
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where('is_registration_open', true);
    }

    // Helper methods
    public function isFull()
    {
        if (!$this->max_participants) {
            return false;
        }
        return $this->registrations()->where('status', 'approved')->count() >= $this->max_participants;
    }

    public function availableSlots()
    {
        if (!$this->max_participants) {
            return null;
        }
        $registered = $this->registrations()->where('status', 'approved')->count();
        return $this->max_participants - $registered;
    }
}