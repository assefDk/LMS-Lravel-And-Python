<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AiClient;

class AiTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test connection to AI service';

    /**
     * Execute the console command.
     */
    public function handle(AiClient $ai)
    {
        $this->info('Testing AI Service...');

        $sampleText = "done";

        $summary = $ai->summarize($sampleText);

        $this->info('Summary: ' . ($summary['summary'] ?? 'No response'));
    }
}
