<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Tambahkan method untuk handle cascade delete
    protected static function boot()
    {
        parent::boot();

        static::deleting(function($user) {
            // Hapus profile terkait
            if ($user->profile) {
                $user->profile->delete();
            }
            
            // Hapus reports terkait jika perlu
            if ($user->reports) {
                $user->reports()->delete();
            }
        });
    }
}