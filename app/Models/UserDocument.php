<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'document_type', 'file_path', 'file_name', 'status', 'uploaded_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
