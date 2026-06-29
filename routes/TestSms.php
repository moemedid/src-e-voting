<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use Illuminate\Console\Command;

class TestSms extends Command
{
    protected $signature = 'sms:test {phone}';
    protected $description = 'Test SMS sending';

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $phone = $this->argument('phone');
        
        $this->info("Testing SMS to: {$phone}");
        
        $this->notificationService->sendSms(
            $phone,
            "Test message from SRC E-voting System. Your system is working!"
        );
        
        $this->info("SMS sent! Check your phone.");
    }
}