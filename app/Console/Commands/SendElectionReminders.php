<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendElectionReminders extends Command
{
    protected $signature = 'elections:send-reminders';
    protected $description = 'Send voting reminders to users who haven\'t voted';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $now = Carbon::now();
        
        // Get active elections ending within 24 hours
        $endingSoon = Election::where('status', 'active')
            ->where('end_date', '<=', $now->copy()->addHours(24))
            ->where('end_date', '>', $now)
            ->get();

        foreach ($endingSoon as $election) {
            $hoursRemaining = ceil($now->diffInHours($election->end_date));
            
            // Get users who haven't voted
            $votedUserIds = $election->voteReceipts()->pluck('user_id')->toArray();
            $nonVoters = User::where('is_active', true)
                ->where('is_admin', false)
                ->whereNotIn('id', $votedUserIds)
                ->get();

            foreach ($nonVoters as $user) {
                $this->notificationService->sendVotingReminder($election, $user, $hoursRemaining);
                $this->info("Reminder sent to: {$user->email}");
            }
        }

        $this->info('Reminders sent successfully!');
    }
}