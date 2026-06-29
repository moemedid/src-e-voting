<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'student_id',
        'faculty',
        'program',
        'year_of_study',
        'is_admin',
        'is_active',
        'email_verified_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function otpCodes()
    {
        return $this->hasMany(OtpCode::class);
    }

    public function votingSessions()
    {
        return $this->hasMany(VotingSession::class);
    }

    public function voteReceipts()
{
    return $this->hasMany(\App\Models\VoteReceipt::class);
}

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function hasVotedInElection($electionId)
    {
        return $this->voteReceipts()->where('election_id', $electionId)->exists();
    }

    public function isEligibleForElection($electionId)
    {
        // Add eligibility logic based on your requirements
        return $this->is_active && !$this->hasVotedInElection($electionId);
    }
}