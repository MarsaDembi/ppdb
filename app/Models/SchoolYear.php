<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    protected $fillable = [
        'year',
        'is_active',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
