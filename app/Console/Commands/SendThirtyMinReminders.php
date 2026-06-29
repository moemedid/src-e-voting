<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Models\VoteReceipt;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendThirtyMinReminders extends Command
{
    protected $signature = 'elections:send-30min-reminders';
    protected $description = 'Send reminders 30 minutes before election closes';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $now = Carbon::now();
        
        // Get elections ending in exactly 30 minutes (± 2 minutes)
        $targetTime = $now->copy()->addMinutes(30);
        
        $electionsEndingSoon = Election::where('status', 'active')
            ->where('end_date', '>=', $targetTime->copy()->subMinutes(2))
            ->where('end_date', '<=', $targetTime->copy()->addMinutes(2))
            ->where('is_published', true)
            ->get();

        foreach ($electionsEndingSoon as $election) {
            $votedUserIds = $election->voteReceipts()->pluck('user_id')->toArray();
            $nonVoters = User::where('is_active', true)
                ->where('is_admin', false)
                ->whereNotIn('id', $votedUserIds)
                ->get();

            $sentCount = 0;
            foreach ($nonVoters as $user) {
                $this->notificationService->sendThirtyMinReminder($election, $user);
                $sentCount++;
            }

            $this->info("30-minute reminders sent to {$sentCount} users for election: {$election->name}");
        }

        $this->info('30-minute reminders completed!');
    }
}