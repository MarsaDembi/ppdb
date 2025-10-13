<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFile extends Model
{
   
    protected $fillable = [
        'user_id',
        'family_card',
        'birth_certificate',
        'school_certificate',
        'transfer_letter',
        'proof_payment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }
}
