<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KtaCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'card_number', 'issue_date', 'expiry_date', 'qr_code', 'status',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
