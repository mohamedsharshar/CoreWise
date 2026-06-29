<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$languages = ['ar', 'en'];
$missing = [];

// Get all files
$files = [];
$dirs = ['app', 'resources/views'];

foreach ($dirs as $dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dir)));
    foreach ($iterator as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['php', 'vue'])) {
            $files[] = $file->getPathname();
        }
    }
}

// Extract keys
$keys = [];
foreach ($files as $file) {
    $content = file_get_contents($file);
    // match __('key') or trans('key') or @lang('key')
    preg_match_all("/(?:__|trans|@lang)\(\s*'([^']+)'\s*\)/", $content, $matches);
    if (!empty($matches[1])) {
        foreach ($matches[1] as $key) {
            $keys[] = $key;
        }
    }
    // match "key" with double quotes
    preg_match_all('/(?:__|trans|@lang)\(\s*"([^"]+)"\s*\)/', $content, $matches2);
    if (!empty($matches2[1])) {
        foreach ($matches2[1] as $key) {
            $keys[] = $key;
        }
    }
}

$keys = array_unique($keys);
$translator = app('translator');

foreach ($languages as $lang) {
    app()->setLocale($lang);
    foreach ($keys as $key) {
        // Skip keys with variables or strings that aren't translation keys (contain spaces)
        if (strpos($key, ' ') !== false) {
            continue;
        }
        
        if (!$translator->has($key, $lang, false)) {
            $missing[$lang][] = $key;
        }
    }
}

foreach ($languages as $lang) {
    echo "=== Missing keys for $lang ===\n";
    if (empty($missing[$lang])) {
        echo "None!\n";
    } else {
        foreach ($missing[$lang] as $k) {
            echo "- $k\n";
        }
    }
    echo "\n";
}
