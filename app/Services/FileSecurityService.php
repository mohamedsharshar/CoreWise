<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileSecurityService
{
    /**
     * Allowed MIME types for each category
     */
    private const ALLOWED_MIME_TYPES = [
        'document' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
        ],
        'image' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
        ],
        'archive' => [
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed',
            'application/gzip',
        ],
        'audio' => [
            'audio/mpeg',
            'audio/mp3',
            'audio/wav',
            'audio/x-wav',
            'audio/mp4',
            'audio/x-m4a',
            'audio/aac',
            'audio/ogg',
            'audio/webm',
            'video/webm',
        ],
        'code' => [
            'application/json',
            'application/x-ipynb+json',
            'application/xml',
            'text/xml',
            'application/x-yaml',
            'text/yaml',
            'text/x-yaml',
            'text/plain',
            'text/markdown',
            'text/csv',
            'text/x-python',
            'application/javascript',
            'text/javascript',
            'text/x-typescript',
            'text/x-java-source',
            'text/x-c',
            'text/x-c++src',
            'text/x-csharp',
            'text/x-go',
            'text/x-ruby',
            'text/x-kotlin',
            'text/x-swift',
            'application/sql',
            'text/x-sql',
            'application/octet-stream',
        ],
    ];

    /**
     * Code / data files allowed only for private chat attachments.
     */
    private const CHAT_CODE_EXTENSIONS = [
        'json',
        'ipynb',
        'py',
        'txt',
        'md',
        'csv',
        'yml',
        'yaml',
        'xml',
        'log',
        'js',
        'ts',
        'jsx',
        'tsx',
        'java',
        'c',
        'cpp',
        'h',
        'hpp',
        'cs',
        'go',
        'rs',
        'rb',
        'kt',
        'swift',
        'dart',
        'sql',
    ];

    /**
     * Dangerous file extensions that should never be allowed
     */
    private const DANGEROUS_EXTENSIONS = [
        'php',
        'php3',
        'php4',
        'php5',
        'phtml',
        'phar',
        'exe',
        'com',
        'bat',
        'cmd',
        'sh',
        'bash',
        'js',
        'jar',
        'app',
        'deb',
        'rpm',
        'vbs',
        'vbe',
        'ws',
        'wsf',
        'wsh',
        'scr',
        'dll',
        'sys',
        'drv',
        'asp',
        'aspx',
        'jsp',
        'jspx',
        'cgi',
        'pl',
        'py',
        'rb',
        'sql',
        'db',
        'sqlite',
    ];

    /**
     * Maximum file sizes by category (in bytes)
     */
    private const MAX_FILE_SIZES = [
        'document' => 10 * 1024 * 1024,  // 10MB
        'image' => 5 * 1024 * 1024,      // 5MB
        'archive' => 50 * 1024 * 1024,   // 50MB
        'default' => 10 * 1024 * 1024,   // 10MB
    ];

    /**
     * Validate uploaded file security
     *
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public function validateFile(UploadedFile $file, string $category = 'document'): array
    {
        // 1. Check if file was uploaded successfully
        if (! $file->isValid()) {
            return [
                'valid' => false,
                'error' => 'فشل رفع الملف. الرجاء المحاولة مرة أخرى.',
            ];
        }

        // 2. Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        if ($this->isDangerousExtension($extension) && ! $this->isAllowedChatCodeExtension($extension, $category)) {
            Log::warning('Dangerous file upload attempt', [
                'extension' => $extension,
                'original_name' => $file->getClientOriginalName(),
                'ip' => request()->ip(),
                'user_id' => auth()->id(),
            ]);

            return [
                'valid' => false,
                'error' => 'نوع الملف غير مسموح به لأسباب أمنية.',
            ];
        }

        // 3. Check MIME type (real, not from extension)
        $mimeType = $file->getMimeType();
        if (! $this->isAllowedMimeType($mimeType, $category)) {
            Log::warning('Invalid MIME type upload attempt', [
                'mime_type' => $mimeType,
                'extension' => $extension,
                'original_name' => $file->getClientOriginalName(),
                'ip' => request()->ip(),
                'user_id' => auth()->id(),
            ]);

            return [
                'valid' => false,
                'error' => 'نوع الملف غير مسموح به.',
            ];
        }

        // 4. Check file size
        $maxSize = self::MAX_FILE_SIZES[$category] ?? self::MAX_FILE_SIZES['default'];
        if ($file->getSize() > $maxSize) {
            return [
                'valid' => false,
                'error' => 'حجم الملف كبير جداً. الحد الأقصى: '.$this->formatBytes($maxSize),
            ];
        }

        // 5. Check for double extensions (e.g., file.pdf.php)
        if ($this->hasDoubleExtension($file->getClientOriginalName())) {
            Log::warning('Double extension upload attempt', [
                'original_name' => $file->getClientOriginalName(),
                'ip' => request()->ip(),
                'user_id' => auth()->id(),
            ]);

            return [
                'valid' => false,
                'error' => 'اسم الملف غير صالح.',
            ];
        }

        // 6. Scan file content for malicious patterns
        if (! $this->shouldBypassContentPatternScan($category, $extension)) {
            $contentCheck = $this->scanFileContent($file);
            if (! $contentCheck['safe']) {
                return [
                    'valid' => false,
                    'error' => $contentCheck['error'],
                ];
            }
        }

        // 7. Scan with external antivirus if configured / available
        $antivirusCheck = $this->scanWithAntivirus($file);
        if (! $antivirusCheck['safe']) {
            return [
                'valid' => false,
                'error' => $antivirusCheck['error'],
            ];
        }

        // 8. Check filename for malicious characters
        if (! $this->isValidFilename($file->getClientOriginalName())) {
            return [
                'valid' => false,
                'error' => 'اسم الملف يحتوي على أحرف غير مسموح بها.',
            ];
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Securely store uploaded file
     *
     * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
     */
    public function secureStore(UploadedFile $file, string $directory, string $disk = 'private'): array
    {
        try {
            // Generate secure random filename
            $extension = strtolower($file->getClientOriginalExtension());
            $filename = $this->generateSecureFilename($extension);

            // Ensure directory exists and is secure
            $fullPath = $directory.'/'.$filename;

            // Store file
            $path = $file->storeAs($directory, $filename, $disk);

            if (! $path) {
                return [
                    'success' => false,
                    'path' => null,
                    'error' => 'فشل حفظ الملف.',
                ];
            }

            // Set secure permissions (if local storage)
            if ($disk === 'private' || $disk === 'local') {
                $fullDiskPath = Storage::disk($disk)->path($path);
                if (file_exists($fullDiskPath)) {
                    chmod($fullDiskPath, 0640); // rw-r-----
                }
            }

            Log::info('File uploaded successfully', [
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'user_id' => auth()->id(),
            ]);

            return [
                'success' => true,
                'path' => $path,
                'error' => null,
            ];
        } catch (\Exception $e) {
            Log::error('File upload error', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
                'user_id' => auth()->id(),
            ]);

            return [
                'success' => false,
                'path' => null,
                'error' => 'حدث خطأ أثناء حفظ الملف.',
            ];
        }
    }

    /**
     * Check if extension is dangerous
     */
    private function isDangerousExtension(string $extension): bool
    {
        return in_array($extension, self::DANGEROUS_EXTENSIONS);
    }

    /**
     * Check if MIME type is allowed for category
     */
    private function isAllowedMimeType(string $mimeType, string $category): bool
    {
        $allowedTypes = $category === 'chat_attachment'
            ? array_merge(
                self::ALLOWED_MIME_TYPES['document'],
                array_diff(self::ALLOWED_MIME_TYPES['image'], ['image/svg+xml']),
                self::ALLOWED_MIME_TYPES['archive'],
                self::ALLOWED_MIME_TYPES['audio'],
                self::ALLOWED_MIME_TYPES['code'],
            )
            : (self::ALLOWED_MIME_TYPES[$category] ?? []);

        // If category not found, check all categories
        if (empty($allowedTypes)) {
            foreach (self::ALLOWED_MIME_TYPES as $types) {
                if (in_array($mimeType, $types, true)) {
                    return true;
                }
            }

            return false;
        }

        return in_array($mimeType, $allowedTypes, true);
    }

    /**
     * Check for double extensions
     */
    private function hasDoubleExtension(string $filename): bool
    {
        $parts = explode('.', $filename);

        // If more than 2 parts (name.ext1.ext2)
        if (count($parts) > 2) {
            // Check if any part before the last is a dangerous extension
            array_pop($parts); // Remove last extension
            foreach ($parts as $part) {
                if ($this->isDangerousExtension(strtolower($part))) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Scan file content for malicious patterns
     */
    private function scanFileContent(UploadedFile $file): array
    {
        try {
            // Skip binary files - they can trigger false positives
            $mimeType = $file->getMimeType();
            $binaryPrefixes = [
                'image/',
                'video/',
                'audio/',
                'application/pdf',
                'application/zip',
                'application/x-rar',
                'application/vnd.ms-',
                'application/vnd.openxmlformats-',
                'application/msword',
                'application/octet-stream',
            ];

            foreach ($binaryPrefixes as $prefix) {
                if (str_starts_with($mimeType, $prefix) || $mimeType === $prefix) {
                    return ['safe' => true];
                }
            }

            // Read first 8KB of file
            $handle = fopen($file->getRealPath(), 'rb');
            if (! $handle) {
                return ['safe' => true];
            }

            $content = fread($handle, 8192);
            fclose($handle);

            // Patterns to detect
            $maliciousPatterns = [
                '/<\?php/i',
                '/<script/i',
                '/eval\s*\(/i',
                '/base64_decode/i',
                '/exec\s*\(/i',
                '/system\s*\(/i',
                '/passthru\s*\(/i',
                '/shell_exec/i',
                '/`.*`/i',
                '/\$_GET/i',
                '/\$_POST/i',
                '/\$_REQUEST/i',
                '/\$_SERVER/i',
            ];

            foreach ($maliciousPatterns as $pattern) {
                if (preg_match($pattern, $content)) {
                    Log::warning('Malicious content detected in file', [
                        'pattern' => $pattern,
                        'file' => $file->getClientOriginalName(),
                        'ip' => request()->ip(),
                        'user_id' => auth()->id(),
                    ]);

                    return [
                        'safe' => false,
                        'error' => 'تم اكتشاف محتوى مشبوه في الملف.',
                    ];
                }
            }

            return ['safe' => true];
        } catch (\Exception $e) {
            Log::error('Error scanning file content', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName(),
            ]);

            // If we can't scan, allow but log
            return ['safe' => true];
        }
    }

    /**
     * Check if filename is valid
     */
    private function isValidFilename(string $filename): bool
    {
        // Remove extension for checking
        $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);

        // Check for null bytes
        if (strpos($nameWithoutExt, "\0") !== false) {
            return false;
        }

        // Check for path traversal attempts
        if (strpos($nameWithoutExt, '..') !== false) {
            return false;
        }

        // Check for directory separators
        if (strpos($nameWithoutExt, '/') !== false || strpos($nameWithoutExt, '\\') !== false) {
            return false;
        }

        // Check for control characters
        if (preg_match('/[\x00-\x1F\x7F]/', $nameWithoutExt)) {
            return false;
        }

        return true;
    }

    /**
     * Generate secure random filename
     */
    private function generateSecureFilename(string $extension): string
    {
        return Str::uuid().'.'.$extension;
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }

    /**
     * Get file metadata
     */
    public function getFileMetadata(UploadedFile $file): array
    {
        $extension = $file->getClientOriginalExtension();
        if (empty($extension)) {
            $extension = $file->guessExtension() ?? '';
        }

        $originalName = $file->getClientOriginalName();
        if (empty(pathinfo($originalName, PATHINFO_EXTENSION)) && !empty($extension)) {
            $originalName .= '.' . $extension;
        }

        return [
            'original_name' => $originalName,
            'extension' => $extension,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'size_formatted' => $this->formatBytes($file->getSize()),
            'hash' => hash_file('sha256', $file->getRealPath()),
        ];
    }

    /**
     * Check if file is an image and validate it
     */
    public function validateImage(UploadedFile $file): array
    {
        if (! str_starts_with($file->getMimeType(), 'image/')) {
            return [
                'valid' => false,
                'error' => 'الملف ليس صورة.',
            ];
        }

        try {
            // Try to get image dimensions (will fail if not a real image)
            $imageInfo = getimagesize($file->getRealPath());

            if ($imageInfo === false) {
                return [
                    'valid' => false,
                    'error' => 'الملف تالف أو ليس صورة صالحة.',
                ];
            }

            // Check dimensions
            [$width, $height] = $imageInfo;

            if ($width > 10000 || $height > 10000) {
                return [
                    'valid' => false,
                    'error' => 'أبعاد الصورة كبيرة جداً.',
                ];
            }

            if ($width < 10 || $height < 10) {
                return [
                    'valid' => false,
                    'error' => 'أبعاد الصورة صغيرة جداً.',
                ];
            }

            return [
                'valid' => true,
                'width' => $width,
                'height' => $height,
            ];
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'error' => 'فشل التحقق من الصورة.',
            ];
        }
    }

    /**
     * Sanitize filename for display
     */
    public function sanitizeFilename(string $filename): string
    {
        // Remove any path components
        $filename = basename($filename);

        // Remove null bytes
        $filename = str_replace("\0", '', $filename);

        // Remove control characters
        $filename = preg_replace('/[\x00-\x1F\x7F]/', '', $filename);

        return $filename;
    }

    private function isAllowedChatCodeExtension(string $extension, string $category): bool
    {
        return $category === 'chat_attachment'
            && in_array($extension, self::CHAT_CODE_EXTENSIONS, true);
    }

    private function shouldBypassContentPatternScan(string $category, string $extension): bool
    {
        return $this->isAllowedChatCodeExtension($extension, $category);
    }

    /**
     * Scan file with an external antivirus engine when available.
     */
    private function scanWithAntivirus(UploadedFile $file): array
    {
        if (! config('file_security.antivirus.enabled', true)) {
            return ['safe' => true];
        }

        $scanner = $this->resolveAntivirusScanner();

        if (! $scanner) {
            Log::warning('Antivirus scan skipped because no scanner was detected', [
                'file' => $file->getClientOriginalName(),
                'user_id' => auth()->id(),
            ]);

            if (config('file_security.antivirus.fail_closed', false)) {
                return [
                    'safe' => false,
                    'error' => 'Attachment security scan is currently unavailable.',
                ];
            }

            return ['safe' => true];
        }

        try {
            $result = Process::timeout((int) config('file_security.antivirus.timeout', 90))
                ->run($this->buildAntivirusCommand($scanner, $file));

            return $this->interpretAntivirusResult(
                $scanner['driver'],
                $result->exitCode(),
                trim($result->output().PHP_EOL.$result->errorOutput())
            );
        } catch (\Throwable $e) {
            Log::error('Antivirus scan failed', [
                'driver' => $scanner['driver'],
                'file' => $file->getClientOriginalName(),
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
            ]);

            if (config('file_security.antivirus.fail_closed', false)) {
                return [
                    'safe' => false,
                    'error' => 'Attachment security scan failed.',
                ];
            }

            return ['safe' => true];
        }
    }

    private function resolveAntivirusScanner(): ?array
    {
        $driver = (string) config('file_security.antivirus.driver', 'auto');
        $configuredBinary = config('file_security.antivirus.binary');

        if ($configuredBinary) {
            $resolvedDriver = $driver === 'auto'
                ? (str_contains(strtolower((string) $configuredBinary), 'mpcmdrun') ? 'windows_defender' : 'clamav')
                : $driver;

            return [
                'driver' => $resolvedDriver,
                'binary' => (string) $configuredBinary,
            ];
        }

        if ($driver === 'auto' || $driver === 'windows_defender') {
            $binary = $this->detectWindowsDefenderBinary();

            if ($binary) {
                return [
                    'driver' => 'windows_defender',
                    'binary' => $binary,
                ];
            }
        }

        if ($driver === 'auto' || $driver === 'clamav') {
            foreach (['/usr/bin/clamscan', '/usr/local/bin/clamscan'] as $candidate) {
                if (is_file($candidate)) {
                    return [
                        'driver' => 'clamav',
                        'binary' => $candidate,
                    ];
                }
            }
        }

        return null;
    }

    private function detectWindowsDefenderBinary(): ?string
    {
        $candidates = [
            'C:\\Program Files\\Windows Defender\\MpCmdRun.exe',
        ];

        $platformDir = 'C:\\ProgramData\\Microsoft\\Windows Defender\\Platform';

        if (is_dir($platformDir)) {
            $directories = glob($platformDir.'\\*', GLOB_ONLYDIR) ?: [];
            rsort($directories);

            foreach ($directories as $directory) {
                $candidates[] = $directory.'\\MpCmdRun.exe';
            }
        }

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function buildAntivirusCommand(array $scanner, UploadedFile $file): array
    {
        return match ($scanner['driver']) {
            'windows_defender' => [
                $scanner['binary'],
                '-Scan',
                '-ScanType',
                '3',
                '-File',
                $file->getRealPath(),
                '-DisableRemediation',
            ],
            default => [
                $scanner['binary'],
                '--no-summary',
                $file->getRealPath(),
            ],
        };
    }

    private function interpretAntivirusResult(string $driver, int $exitCode, string $output): array
    {
        if ($driver === 'windows_defender') {
            if ($this->isAntivirusInfrastructureError($output)) {
                Log::warning('Windows Defender scan infrastructure failed', [
                    'exit_code' => $exitCode,
                    'output' => $output,
                    'user_id' => auth()->id(),
                ]);

                if (config('file_security.antivirus.fail_closed', false)) {
                    return [
                        'safe' => false,
                        'error' => 'Attachment security scan failed.',
                    ];
                }

                return ['safe' => true];
            }

            if ($exitCode === 0 && preg_match('/found no threats/i', $output)) {
                return ['safe' => true];
            }

            if ($this->windowsDefenderOutputIndicatesThreat($output)) {
                Log::warning('Windows Defender detected a threat in uploaded file', [
                    'exit_code' => $exitCode,
                    'output' => $output,
                    'user_id' => auth()->id(),
                ]);

                return [
                    'safe' => false,
                    'error' => 'Malware detected in attachment.',
                ];
            }

            if ($exitCode === 0) {
                return ['safe' => true];
            }
        } else {
            if ($exitCode === 0) {
                return ['safe' => true];
            }

            if ($exitCode === 1) {
                Log::warning('ClamAV detected a threat in uploaded file', [
                    'output' => $output,
                    'user_id' => auth()->id(),
                ]);

                return [
                    'safe' => false,
                    'error' => 'Malware detected in attachment.',
                ];
            }
        }

        Log::warning('Antivirus scanner returned an unexpected result', [
            'driver' => $driver,
            'exit_code' => $exitCode,
            'output' => $output,
            'user_id' => auth()->id(),
        ]);

        if (config('file_security.antivirus.fail_closed', false)) {
            return [
                'safe' => false,
                'error' => 'Attachment security scan failed.',
            ];
        }

        return ['safe' => true];
    }

    private function windowsDefenderOutputIndicatesThreat(string $output): bool
    {
        return preg_match('/threat|infected|malware/i', $output) === 1
            && preg_match('/no threats/i', $output) !== 1;
    }

    private function isAntivirusInfrastructureError(string $output): bool
    {
        return preg_match('/initialize failed|failed to start mpengine|0x8007|0x8050|cmdtool: failed|error code/i', $output) === 1;
    }
}
