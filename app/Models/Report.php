<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_profile_id',
        'title',
        'description',
        'location',
        'image',
        'address',
        'category',
        'status'
    ];

    protected $attributes = [
        'status' => 'menunggu'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'menunggu');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'selesai');
    }
}