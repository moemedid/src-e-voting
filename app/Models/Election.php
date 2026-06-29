<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'is_published',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'datetime:Y-m-d H:i:s',
        'end_date' => 'datetime:Y-m-d H:i:s',
        'is_published' => 'boolean',
    ];

    /**
     * Scope for currently active elections (based on dates only)
     */
    public function scopeActive($query)
    {
        return $query->where('is_published', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    /**
     * Scope for upcoming elections
     */
    public function scopeUpcoming($query)
    {
        return $query->where('is_published', true)
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc');
    }

    /**
     * Scope for past elections
     */
    public function scopePast($query)
    {
        return $query->where('is_published', true)
            ->where('end_date', '<', now())
            ->latest('end_date');
    }

    /**
     * Check if election is active based on dates (FR3.2, FR3.3)
     */
    public function isActive()
    {
        $now = now();
        return $this->is_published && 
               $now >= $this->start_date && 
               $now <= $this->end_date;
    }

    /**
     * Check if election is upcoming
     */
    public function isUpcoming()
    {
        return $this->is_published && now() < $this->start_date;
    }

    /**
     * Check if election is completed
     */
    public function isCompleted()
    {
        return $this->is_published && now() > $this->end_date;
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function voteReceipts()
    {
        return $this->hasMany(VoteReceipt::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTotalVotersAttribute()
    {
        return User::where('is_active', true)->where('is_admin', false)->count();
    }

    public function getVotesCastAttribute()
    {
        return $this->voteReceipts()->count();
    }
    /**
 * Auto-update status based on current time
 * This ensures elections become active exactly when they should
 */
public function autoUpdateStatus()
{
    $now = now();
    
    if ($this->is_published) {
        if ($now >= $this->start_date && $now <= $this->end_date) {
            if ($this->status !== 'active') {
                $this->status = 'active';
                $this->saveQuietly(); // Save without triggering events
            }
        } elseif ($now > $this->end_date) {
            if ($this->status !== 'completed') {
                $this->status = 'completed';
                $this->saveQuietly();
            }
        }
    }
}

/**
 * Boot method to auto-update status on retrieval
 */
protected static function booted()
{
    static::retrieved(function ($election) {
        $election->autoUpdateStatus();
    });
}

    /**
     * Get time remaining for countdown (FR3.8)
     */
    public function getTimeRemainingAttribute()
    {
        $now = now();
        
        if ($now > $this->end_date) {
            return 'Ended';
        }
        
        if ($now < $this->start_date) {
            $diff = $now->diff($this->start_date);
            $parts = [];
            if ($diff->d > 0) $parts[] = $diff->d . 'd';
            if ($diff->h > 0) $parts[] = $diff->h . 'h';
            if ($diff->i > 0) $parts[] = $diff->i . 'm';
            return 'Starts in ' . implode(' ', $parts);
        }
        
        $diff = $now->diff($this->end_date);
        
        $parts = [];
        if ($diff->d > 0) $parts[] = $diff->d . 'd';
        if ($diff->h > 0) $parts[] = $diff->h . 'h';
        if ($diff->i > 0) $parts[] = $diff->i . 'm';
        
        return implode(' ', $parts);
    }

    /**
     * Get turnout percentage (FR6.6)
     */
    public function getTurnoutPercentageAttribute()
    {
        $totalVoters = User::where('is_active', true)->where('is_admin', false)->count();
        $votesCast = $this->voteReceipts()->count();
        
        return $totalVoters > 0 ? round(($votesCast / $totalVoters) * 100, 2) : 0;
    }

    /**
     * Get results for this election
     */
    public function getResults()
    {
        $results = [];
        foreach ($this->positions as $position) {
            $candidates = $position->candidates()->withCount('votes')->get();
            $totalVotes = $candidates->sum('votes_count');
            
            $results[$position->name] = $candidates->map(function($candidate) use ($totalVotes) {
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party_affiliation ?? 'Independent',
                    'votes' => $candidate->votes_count,
                    'percentage' => $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0
                ];
            })->sortByDesc('votes')->values();
        }
        return $results;
    }
}