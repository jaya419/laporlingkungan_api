<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidNik extends Model
{
    use HasFactory;

    protected $table = 'valid_niks';

    protected $fillable = [
        'nik',
        'full_name',
        'added_by'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'added_by');
    }
}