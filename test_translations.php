<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test translations for all languages
$languages = ['ar', 'en', 'fr'];

echo "=== Testing Translations ===\n\n";

foreach ($languages as $lang) {
    app()->setLocale($lang);
    echo "Language: $lang\n";
    echo "home.features.employee.title: " . __('home.features.employee.title') . "\n";
    echo "home.features.time.title: " . __('home.features.time.title') . "\n";
    echo "home.features.payroll.title: " . __('home.features.payroll.title') . "\n";
    echo "home.features.recruitment.title: " . __('home.features.recruitment.title') . "\n";
    echo "home.features.reports.title: " . __('home.features.reports.title') . "\n";
    echo "\n";
}

echo "=== Translation Files Check ===\n\n";

foreach ($languages as $lang) {
    $path = base_path("lang/$lang/home.php");
    echo "$lang: " . (file_exists($path) ? "EXISTS ✓" : "MISSING ✗") . "\n";
    
    if (file_exists($path)) {
        $translations = include $path;
        echo "  - Has 'features' key: " . (isset($translations['features']) ? "YES ✓" : "NO ✗") . "\n";
        echo "  - Has 'features.employee': " . (isset($translations['features']['employee']) ? "YES ✓" : "NO ✗") . "\n";
        echo "  - Has 'features.time': " . (isset($translations['features']['time']) ? "YES ✓" : "NO ✗") . "\n";
    }
    echo "\n";
}
