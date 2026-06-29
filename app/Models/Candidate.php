<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'position_id',
        'name',
        'student_id',
        'party_affiliation',
        'manifesto',
        'photo',
        'is_approved',
        'display_order'
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'display_order' => 'integer',
    ];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/default-candidate.jpg');
    }

    /**
     * Check if candidate already exists in the same election (any position)
     */
    public static function existsInElection($electionId, $studentId, $excludeId = null)
    {
        $query = self::whereHas('position', function($q) use ($electionId) {
                $q->where('election_id', $electionId);
            })
            ->where('student_id', $studentId);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }

    /**
     * Check if candidate already exists in the same position
     */
    public static function existsInPosition($positionId, $studentId, $excludeId = null)
    {
        $query = self::where('position_id', $positionId)
            ->where('student_id', $studentId);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}