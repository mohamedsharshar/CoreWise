<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Document;
use App\Models\EmployeeDocument;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ScanUploadedFiles extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'files:scan 
                            {--type=all : Type of files to scan (all, documents, employee-documents)}
                            {--days=7 : Scan files uploaded in the last X days}
                            {--fix : Automatically fix issues}';

    /**
     * The console command description.
     */
    protected $description = 'Scan uploaded files for security issues and integrity';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $days = (int) $this->option('days');
        $fix = $this->option('fix');

        $this->info("🔍 Scanning uploaded files from the last {$days} days...");
        $this->newLine();

        $issues = [];

        if ($type === 'all' || $type === 'documents') {
            $issues = array_merge($issues, $this->scanDocuments($days, $fix));
        }

        if ($type === 'all' || $type === 'employee-documents') {
            $issues = array_merge($issues, $this->scanEmployeeDocuments($days, $fix));
        }

        $this->newLine();
        $this->displayResults($issues);

        return Command::SUCCESS;
    }

    /**
     * Scan user documents
     */
    private function scanDocuments(int $days, bool $fix): array
    {
        $this->info('📄 Scanning user documents...');

        $documents = Document::where('created_at', '>=', now()->subDays($days))->get();
        $issues = [];

        $bar = $this->output->createProgressBar($documents->count());
        $bar->start();

        foreach ($documents as $document) {
            $documentIssues = $this->checkDocument($document, $fix);
            if (!empty($documentIssues)) {
                $issues[] = [
                    'type' => 'document',
                    'id' => $document->id,
                    'name' => $document->name,
                    'issues' => $documentIssues,
                ];
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $issues;
    }

    /**
     * Scan employee documents
     */
    private function scanEmployeeDocuments(int $days, bool $fix): array
    {
        $this->info('📋 Scanning employee documents...');

        $documents = EmployeeDocument::where('created_at', '>=', now()->subDays($days))->get();
        $issues = [];

        $bar = $this->output->createProgressBar($documents->count());
        $bar->start();

        foreach ($documents as $document) {
            $documentIssues = $this->checkEmployeeDocument($document, $fix);
            if (!empty($documentIssues)) {
                $issues[] = [
                    'type' => 'employee_document',
                    'id' => $document->id,
                    'title' => $document->title,
                    'issues' => $documentIssues,
                ];
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        return $issues;
    }

    /**
     * Check document for issues
     */
    private function checkDocument($document, bool $fix): array
    {
        $issues = [];

        // Check if file exists
        $disk = Storage::disk('private')->exists($document->file_path) ? 'private' : 
                (Storage::disk('public')->exists($document->file_path) ? 'public' : null);

        if (!$disk) {
            $issues[] = 'File not found in storage';
            
            if ($fix) {
                Log::warning('Missing file detected', [
                    'document_id' => $document->id,
                    'file_path' => $document->file_path,
                ]);
            }
            
            return $issues;
        }

        // Check file size matches
        $actualSize = Storage::disk($disk)->size($document->file_path);
        if ($actualSize !== $document->file_size) {
            $issues[] = "File size mismatch (DB: {$document->file_size}, Actual: {$actualSize})";
            
            if ($fix) {
                $document->update(['file_size' => $actualSize]);
                $issues[] = '✓ Fixed file size';
            }
        }

        // Check for dangerous extensions
        $dangerousExtensions = ['php', 'exe', 'sh', 'bat', 'cmd'];
        if (in_array(strtolower($document->file_type), $dangerousExtensions)) {
            $issues[] = 'Dangerous file extension detected: ' . $document->file_type;
            
            Log::warning('Dangerous file extension', [
                'document_id' => $document->id,
                'extension' => $document->file_type,
                'user_id' => $document->user_id,
            ]);
        }

        // Check if file is in public disk (should be private)
        if ($disk === 'public') {
            $issues[] = 'File stored in public disk (security risk)';
            
            if ($fix) {
                $this->moveToPrivateDisk($document, 'public');
                $issues[] = '✓ Moved to private disk';
            }
        }

        // Check file permissions (if local storage)
        if ($disk === 'private' || $disk === 'local') {
            $fullPath = Storage::disk($disk)->path($document->file_path);
            if (file_exists($fullPath)) {
                $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
                if ($perms !== '0640' && $perms !== '0644') {
                    $issues[] = "Insecure file permissions: {$perms}";
                    
                    if ($fix) {
                        chmod($fullPath, 0640);
                        $issues[] = '✓ Fixed file permissions';
                    }
                }
            }
        }

        return $issues;
    }

    /**
     * Check employee document for issues
     */
    private function checkEmployeeDocument($document, bool $fix): array
    {
        $issues = [];

        // Check if file exists
        if (!Storage::disk('private')->exists($document->file_path)) {
            $issues[] = 'File not found in storage';
            
            if ($fix) {
                Log::warning('Missing employee document file', [
                    'document_id' => $document->id,
                    'file_path' => $document->file_path,
                ]);
            }
            
            return $issues;
        }

        // Check file size matches
        $actualSize = Storage::disk('private')->size($document->file_path);
        if ($actualSize !== $document->file_size) {
            $issues[] = "File size mismatch (DB: {$document->file_size}, Actual: {$actualSize})";
            
            if ($fix) {
                $document->update(['file_size' => $actualSize]);
                $issues[] = '✓ Fixed file size';
            }
        }

        // Check for dangerous extensions
        $dangerousExtensions = ['php', 'exe', 'sh', 'bat', 'cmd'];
        if (in_array(strtolower($document->file_type), $dangerousExtensions)) {
            $issues[] = 'Dangerous file extension detected: ' . $document->file_type;
            
            Log::warning('Dangerous employee document extension', [
                'document_id' => $document->id,
                'extension' => $document->file_type,
                'employee_id' => $document->employee_id,
            ]);
        }

        // Check file permissions
        $fullPath = Storage::disk('private')->path($document->file_path);
        if (file_exists($fullPath)) {
            $perms = substr(sprintf('%o', fileperms($fullPath)), -4);
            if ($perms !== '0640' && $perms !== '0644') {
                $issues[] = "Insecure file permissions: {$perms}";
                
                if ($fix) {
                    chmod($fullPath, 0640);
                    $issues[] = '✓ Fixed file permissions';
                }
            }
        }

        return $issues;
    }

    /**
     * Move document to private disk
     */
    private function moveToPrivateDisk($document, string $fromDisk): void
    {
        try {
            $content = Storage::disk($fromDisk)->get($document->file_path);
            Storage::disk('private')->put($document->file_path, $content);
            Storage::disk($fromDisk)->delete($document->file_path);
            
            Log::info('Document moved to private disk', [
                'document_id' => $document->id,
                'from' => $fromDisk,
                'to' => 'private',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to move document to private disk', [
                'document_id' => $document->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Display scan results
     */
    private function displayResults(array $issues): void
    {
        if (empty($issues)) {
            $this->info('✅ No issues found! All files are secure.');
            return;
        }

        $this->error("⚠️  Found issues in " . count($issues) . " file(s):");
        $this->newLine();

        foreach ($issues as $item) {
            $this->warn("📁 {$item['type']} #{$item['id']}: " . ($item['name'] ?? $item['title']));
            foreach ($item['issues'] as $issue) {
                if (str_starts_with($issue, '✓')) {
                    $this->info("   {$issue}");
                } else {
                    $this->line("   • {$issue}");
                }
            }
            $this->newLine();
        }

        if (!$this->option('fix')) {
            $this->info('💡 Run with --fix option to automatically fix some issues.');
        }
    }
}
