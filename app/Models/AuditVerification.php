<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditVerification extends Model
{
    protected $table = 'audit_verification';
    
    protected $fillable = [
        'vote_hash',
        'block_hash',
        'previous_hash',
        'block_index',
        'timestamp'
    ];
    
    protected $casts = [
        'timestamp' => 'datetime'
    ];
}