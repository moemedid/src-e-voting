<?php

namespace App\Services;

use App\Models\User;
use App\Models\Election;
use Illuminate\Support\Facades\Mail;
use MrRijal\LaravelSms\Facades\Sms;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send notification when voting opens
     */
    public function sendVotingOpenedNotification(Election $election, User $user)
    {
        try {
            $data = [
                'user' => $user,
                'election' => $election
            ];

            Mail::send('emails.voting_opened', $data, function ($message) use ($user, $election) {
                $message->to($user->email, $user->name)
                        ->subject("VOTING NOW OPEN: {$election->name}");
            });

            Log::info("Voting opened notification sent to: {$user->email}");
            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send voting opened email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send reminder 2 hours before election closes
     */
    public function sendTwoHourReminder(Election $election, User $user)
    {
        try {
            $data = [
                'user' => $user,
                'election' => $election,
                'hours' => 2
            ];

            Mail::send('emails.voting_reminder_2hour', $data, function ($message) use ($user, $election) {
                $message->to($user->email, $user->name)
                        ->subject("URGENT: {$election->name} closes in 2 hours!");
            });

            Log::info("2-hour reminder sent to: {$user->email}");
            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send 2-hour reminder email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send reminder 30 minutes before election closes
     */
    public function sendThirtyMinReminder(Election $election, User $user)
    {
        try {
            $data = [
                'user' => $user,
                'election' => $election,
                'minutes' => 30
            ];

            Mail::send('emails.voting_reminder_30min', $data, function ($message) use ($user, $election) {
                $message->to($user->email, $user->name)
                        ->subject("FINAL REMINDER: {$election->name} closes in 30 minutes!");
            });

            Log::info("30-minute reminder sent to: {$user->email}");
            return true;

        } catch (\Exception $e) {
            Log::error("Failed to send 30-minute reminder email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send election start notification
     */
    public function sendElectionStartNotification(Election $election, User $user)
    {
        // Email
        $this->sendEmail(
            $user->email,
            "Election Started: {$election->name}",
            "emails.election_start",
            ['user' => $user, 'election' => $election]
        );

        // SMS (only if user has phone number)
        if ($user->phone) {
            $this->sendSms(
                $user->phone,
                "Voting has started for {$election->name}! Cast your vote at " . url('/voter/dashboard')
            );
        }
    }

    /**
     * Send voting reminder
     */
    public function sendVotingReminder(Election $election, User $user, $hoursRemaining)
    {
        // Email
        $this->sendEmail(
            $user->email,
            "Reminder: {$election->name} ends in {$hoursRemaining} hours",
            "emails.voting_reminder",
            ['user' => $user, 'election' => $election, 'hours' => $hoursRemaining]
        );

        // SMS
        if ($user->phone) {
            $this->sendSms(
                $user->phone,
                "REMINDER: {$election->name} ends in {$hoursRemaining} hours. Don't forget to vote! " . url('/voter/dashboard')
            );
        }
    }

    /**
     * Send election results to all voters
     */
    public function sendResultsToAllVoters(Election $election)
    {
        $voters = User::where('is_active', true)
            ->where('is_admin', false)
            ->get();

        foreach ($voters as $voter) {
            $this->sendEmail(
                $voter->email,
                "Election Results: {$election->name}",
                "emails.election_results",
                ['user' => $voter, 'election' => $election]
            );
        }
    }

    /**
     * Send thank you email after voting
     */
    public function sendThankYouAfterVote(User $user, Election $election, $receiptCode)
    {
        try {
            $data = [
                'user' => $user,
                'election' => $election,
                'receipt_code' => $receiptCode
            ];

            Mail::send('emails.vote_confirmation', $data, function ($message) use ($user) {
                $message->to($user->email, $user->name)
                        ->subject('Thank You for Voting - SRC E-voting System');
            });

            \Log::info("Vote confirmation email sent to: {$user->email}");
            return true;

        } catch (\Exception $e) {
            \Log::error("Failed to send vote confirmation email: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send email
     */
    private function sendEmail($to, $subject, $view, $data)
    {
        try {
            Mail::send($view, $data, function ($message) use ($to, $subject) {
                $message->to($to)
                        ->subject($subject);
            });
            Log::info("Email sent to: {$to}", ['subject' => $subject]);
        } catch (\Exception $e) {
            Log::error("Email failed to: {$to}", ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send SMS
     */
    private function sendSms($to, $message)
    {
        try {
            // Format phone number (ensure it has country code)
            $formattedNumber = $this->formatPhoneNumber($to);
            
            Sms::to($formattedNumber)
                ->message($message)
                ->send();
                
            Log::info("SMS sent to: {$to}");
        } catch (\Exception $e) {
            Log::error("SMS failed to: {$to}", ['error' => $e->getMessage()]);
        }
    }

    /**
     * Format phone number to international format
     */
    private function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add Botswana country code if not present (267)
        if (strlen($phone) == 8) {
            $phone = '267' . $phone;
        }
        
        // Add + prefix
        return '+' . $phone;
    }
}