<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'school_year_id',
        'status',
        'payment_status',
        'registration_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function schoolYear()
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function payment()
    {
        return $this->hasOne(\App\Models\Payment::class);
    }

    /**
     * Cek apakah pembayaran sudah lunas
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
