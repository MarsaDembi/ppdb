<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'registration_id',
        'order_id',
        'snap_token',
        'amount',
        'status',
        'payment_type',
        'transaction_id',
        'va_number',
        'bank',
        'paid_at',
        'midtrans_response',
    ];

    protected $casts = [
        'midtrans_response' => 'array',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Cek apakah pembayaran sudah lunas
     */
    public function isPaid(): bool
    {
        return in_array($this->status, ['settlement', 'capture']);
    }

    /**
     * Scope: hanya yang sudah bayar
     */
    public function scopePaid($query)
    {
        return $query->whereIn('status', ['settlement', 'capture']);
    }
}
