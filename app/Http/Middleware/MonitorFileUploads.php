<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MonitorFileUploads
{
    /**
     * Maximum uploads per user per hour
     */
    private const MAX_UPLOADS_PER_HOUR = 50;

    /**
     * Maximum total size per user per hour (in bytes)
     */
    private const MAX_SIZE_PER_HOUR = 100 * 1024 * 1024; // 100MB

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only monitor file upload requests
        if (!$request->hasFile('file') && !$request->hasFile('document') && !$request->hasFile('attachment')) {
            return $next($request);
        }

        $userId = auth()->id() ?? $request->ip();
        $cacheKeyCount = "file_uploads_count:{$userId}";
        $cacheKeySize = "file_uploads_size:{$userId}";

        // Check upload count
        $uploadCount = Cache::get($cacheKeyCount, 0);
        if ($uploadCount >= self::MAX_UPLOADS_PER_HOUR) {
            Log::warning('Upload rate limit exceeded', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'count' => $uploadCount,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'لقد تجاوزت الحد الأقصى لعدد الملفات المرفوعة في الساعة. الرجاء المحاولة لاحقاً.',
            ], 429);
        }

        // Check total size
        $totalSize = Cache::get($cacheKeySize, 0);
        $files = $this->getAllFiles($request);
        $currentUploadSize = 0;

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $currentUploadSize += $file->getSize();
            }
        }

        if ($totalSize + $currentUploadSize > self::MAX_SIZE_PER_HOUR) {
            Log::warning('Upload size limit exceeded', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'total_size' => $totalSize,
                'current_size' => $currentUploadSize,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'لقد تجاوزت الحد الأقصى لحجم الملفات المرفوعة في الساعة.',
            ], 429);
        }

        // Log upload attempt
        Log::info('File upload attempt', [
            'user_id' => auth()->id(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'file_count' => count($files),
            'total_size' => $currentUploadSize,
            'url' => $request->fullUrl(),
        ]);

        $response = $next($request);

        // If upload was successful, increment counters
        if ($response->isSuccessful()) {
            Cache::put($cacheKeyCount, $uploadCount + 1, now()->addHour());
            Cache::put($cacheKeySize, $totalSize + $currentUploadSize, now()->addHour());

            Log::info('File upload successful', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'file_count' => count($files),
                'total_size' => $currentUploadSize,
            ]);
        }

        return $response;
    }

    /**
     * Get all uploaded files from request
     */
    private function getAllFiles(Request $request): array
    {
        $files = [];

        // Common file input names
        $fileInputs = ['file', 'document', 'attachment', 'image', 'avatar', 'files'];

        foreach ($fileInputs as $input) {
            if ($request->hasFile($input)) {
                $file = $request->file($input);
                
                // Handle array of files
                if (is_array($file)) {
                    $files = array_merge($files, $file);
                } else {
                    $files[] = $file;
                }
            }
        }

        return $files;
    }
}
