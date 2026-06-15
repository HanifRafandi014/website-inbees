<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Testimonial extends Model
{
    use HasFactory;
    protected $fillable = [
        'event_registrations_id',
        'photo',
        'testimoni',
        'bintang'
    ];

    protected $casts = [
        'bintang' => 'integer'
    ];

    public function registration()
    {
        return $this->belongsTo(EventRegistration::class, 'event_registrations_id');
    }
}
