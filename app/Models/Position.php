<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'name',
        'description',
        'max_votes',
        'display_order'
    ];

    protected $casts = [
        'max_votes' => 'integer',
        'display_order' => 'integer',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function getResultsAttribute()
    {
        $candidates = $this->candidates()->withCount('votes')->get();
        $totalVotes = $candidates->sum('votes_count');
        
        return $candidates->map(function ($candidate) use ($totalVotes) {
            return [
                'candidate' => $candidate,
                'votes' => $candidate->votes_count,
                'percentage' => $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0
            ];
        })->sortByDesc('votes')->values();
    }

    /**
     * Check if position already exists in the same election
     */
    public static function isDuplicate($electionId, $positionName, $excludeId = null)
    {
        $query = self::where('election_id', $electionId)
            ->where('name', $positionName);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}