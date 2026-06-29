<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendElectionResults extends Command
{
    protected $signature = 'elections:send-results';
    protected $description = 'Send election results to all voters';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $now = Carbon::now();
        
        // Get elections that just ended (within last 5 minutes)
        $justEnded = Election::where('status', 'active')
            ->where('end_date', '<=', $now)
            ->where('end_date', '>=', $now->copy()->subMinutes(5))
            ->get();

        foreach ($justEnded as $election) {
            // Mark as completed
            $election->update(['status' => 'completed']);
            
            // Send results to all voters
            $this->notificationService->sendResultsToAllVoters($election);
            $this->info("Results sent for election: {$election->name}");
        }

        $this->info('Election results sent successfully!');
    }
}