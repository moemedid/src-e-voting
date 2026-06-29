<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Models\VoteReceipt;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendTwoHourReminders extends Command
{
    protected $signature = 'elections:send-2hour-reminders';
    protected $description = 'Send reminders 2 hours before election closes';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $now = Carbon::now();
        
        // Get elections ending in exactly 2 hours (± 5 minutes)
        $targetTime = $now->copy()->addHours(2);
        
        $electionsEndingSoon = Election::where('status', 'active')
            ->where('end_date', '>=', $targetTime->copy()->subMinutes(5))
            ->where('end_date', '<=', $targetTime->copy()->addMinutes(5))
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
                $this->notificationService->sendTwoHourReminder($election, $user);
                $sentCount++;
            }

            $this->info("2-hour reminders sent to {$sentCount} users for election: {$election->name}");
        }

        $this->info('2-hour reminders completed!');
    }
}