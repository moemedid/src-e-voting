<?php

namespace App\Console\Commands;

use App\Models\Election;
use Illuminate\Console\Command;

class UpdateElectionStatus extends Command
{
    protected $signature = 'elections:update-status';
    protected $description = 'Update election statuses based on current time';

    public function handle()
    {
        $now = now();
        
        $upcomingToActive = Election::where('status', 'upcoming')
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->update(['status' => 'active']);
            
        $activeToCompleted = Election::where('status', 'active')
            ->where('end_date', '<', $now)
            ->update(['status' => 'completed']);
            
        $this->info("Updated {$upcomingToActive} elections to active");
        $this->info("Updated {$activeToCompleted} elections to completed");
    }
}