<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Services\AuditService;
use Illuminate\Console\Command;

class CloseElection extends Command
{
    protected $signature = 'elections:close';
    protected $description = 'Close expired elections and mark them as completed';

    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        parent::__construct();
        $this->auditService = $auditService;
    }

    public function handle()
    {
        $elections = Election::where('status', 'active')
            ->where('end_date', '<=', now())
            ->get();

        foreach ($elections as $election) {
            $election->update(['status' => 'completed']);
            
            $this->auditService->logModelChange($election, 'auto_closed');
            
            $this->info("Closed election: {$election->name}");
        }

        $this->info("Closed {$elections->count()} elections.");
    }
}