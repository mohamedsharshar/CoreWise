<?php

namespace App\Console\Commands;

use App\Models\CalendarEvent;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ArchiveOldCalendarEvents extends Command
{
    protected $signature = 'calendar:archive-old-events 
                            {--days=0 : Archive events older than X days (0 = today)}
                            {--force : Force archive even if already archived}';
    
    protected $description = 'Archive (soft delete) calendar events that have passed';

    public function handle()
    {
        $daysAgo = (int) $this->option('days');
        $targetDate = Carbon::today()->subDays($daysAgo);
        
        $this->info("Archiving events before: {$targetDate->format('Y-m-d')}");
        
        // Get past events that are not deleted yet
        $query = CalendarEvent::where('date', '<', $targetDate);
        
        if (!$this->option('force')) {
            $query->whereNull('deleted_at');
        }
        
        $events = $query->get();
        
        if ($events->isEmpty()) {
            $this->info('No events to archive.');
            return Command::SUCCESS;
        }
        
        $count = 0;
        $bar = $this->output->createProgressBar($events->count());
        $bar->start();
        
        foreach ($events as $event) {
            // Soft delete the event
            $event->delete();
            $count++;
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("✓ Archived {$count} calendar events.");
        $this->comment('Note: HR/Admin users can still view archived events.');
        
        return Command::SUCCESS;
    }
}
