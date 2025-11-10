<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'transaction_id', 'amount', 'payment_type', 'payment_method', 'status', 'midtrans_token', 'paid_at', 'expired_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
