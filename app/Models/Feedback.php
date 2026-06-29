<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $fillable = [
        'user_id', 'election_id', 'rating', 'comment', 'experience'
    ];
    
    protected $casts = [
        'rating' => 'integer'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function election()
    {
        return $this->belongsTo(Election::class);
    }
}