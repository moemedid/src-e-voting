<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendVotingOpenedNotifications extends Command
{
    protected $signature = 'elections:send-opened-notifications';
    protected $description = 'Send notifications when voting opens';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $now = Carbon::now();
        
        // Get elections that just started (within last 5 minutes)
        $justStarted = Election::where('status', 'active')
            ->where('start_date', '<=', $now)
            ->where('start_date', '>=', $now->copy()->subMinutes(5))
            ->where('is_published', true)
            ->get();

        foreach ($justStarted as $election) {
            $users = User::where('is_active', true)
                ->where('is_admin', false)
                ->get();

            $sentCount = 0;
            foreach ($users as $user) {
                $this->notificationService->sendVotingOpenedNotification($election, $user);
                $sentCount++;
            }

            $this->info("Voting opened notifications sent to {$sentCount} users for election: {$election->name}");
        }

        $this->info('Voting opened notifications completed!');
    }
}