<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSubmissionApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_submission_id',
        'approver_id',
        'action',
        'level',
        'comment',
    ];

    public function submission()
    {
        return $this->belongsTo(ProfileSubmission::class, 'profile_submission_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
