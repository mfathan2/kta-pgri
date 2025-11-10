<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_profile_id',
        'user_id',
        'type',
        'data',
        'payload',
        'status',
        'notes',
        'requires_levels',
        'current_level',
        'submitted_at',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'requires_levels' => 'array',
        'submitted_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function memberProfile()
    {
        return $this->belongsTo(MemberProfile::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approvals()
    {
        return $this->hasMany(ProfileSubmissionApproval::class);
    }

    /**
     * Check if submission is pending
     */
    public function isPending(): bool
    {
        return in_array($this->status, ['pending', 'partial']);
    }

    /**
     * Check if submission is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if submission is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Get rejection reason/notes
     */
    public function getRejectionReason(): ?string
    {
        if ($this->isRejected()) {
            return $this->notes;
        }

        return null;
    }
}
