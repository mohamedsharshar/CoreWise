<?php

namespace App\Console\Commands;

use App\Models\OcrHistory;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CleanupOldOcrHistory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ocr:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete OCR history older than 7 days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting OCR history cleanup...');
        
        $deletedCount = OcrHistory::olderThan(7)->delete();
        
        if ($deletedCount > 0) {
            $this->info("✓ Deleted {$deletedCount} old OCR history records (older than 7 days).");
        } else {
            $this->info('✓ No old records to delete.');
        }
        
        return Command::SUCCESS;
    }
}
