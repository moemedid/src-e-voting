<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendReminders extends Command
{
    protected $signature = 'voting:send-reminders';
    protected $description = 'Send voting reminders to students who haven\'t voted';

    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        parent::__construct();
        $this->auditService = $auditService;
    }

    public function handle()
    {
        $activeElections = Election::where('status', 'active')->get();

        foreach ($activeElections as $election) {
            $votedUserIds = $election->voteReceipts()->pluck('user_id')->toArray();
            
            $nonVoters = User::where('is_active', true)
                ->whereNotIn('id', $votedUserIds)
                ->limit(100) // Limit to avoid overwhelming the system
                ->get();

            foreach ($nonVoters as $user) {
                // Queue email sending
                Mail::queue('emails.voting-reminder', [
                    'user' => $user,
                    'election' => $election
                ], function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Reminder: Vote in SRC Elections');
                });

                $this->auditService->log('reminder_sent', User::class, $user->id);
            }

            $this->info("Sent reminders to {$nonVoters->count()} students for {$election->name}");
        }
    }
}