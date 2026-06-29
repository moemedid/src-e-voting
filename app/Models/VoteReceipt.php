<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class VoteReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'election_id',
        'receipt_code',
        'vote_hash'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($receipt) {
            $receipt->receipt_code = $receipt->receipt_code ?? 'VOTE-' . strtoupper(Str::random(10));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }
}