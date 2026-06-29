<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendElectionStartNotifications extends Command
{
    protected $signature = 'elections:send-start-notifications';
    protected $description = 'Send notifications when elections start';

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
            ->get();

        foreach ($justStarted as $election) {
            $users = User::where('is_active', true)
                ->where('is_admin', false)
                ->get();

            foreach ($users as $user) {
                $this->notificationService->sendElectionStartNotification($election, $user);
                $this->info("Start notification sent to: {$user->email}");
            }
        }

        $this->info('Election start notifications sent successfully!');
    }
}