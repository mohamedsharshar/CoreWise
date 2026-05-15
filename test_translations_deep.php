<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Deep Translation Test ===\n\n";

// Test Arabic
app()->setLocale('ar');
echo "Current Locale: " . app()->getLocale() . "\n";
echo "Lang Path: " . app()->langPath() . "\n\n";

$arFile = base_path('lang/ar/home.php');
echo "Loading: $arFile\n";
$arData = include $arFile;

echo "Type: " . gettype($arData) . "\n";
echo "Is Array: " . (is_array($arData) ? 'YES' : 'NO') . "\n";

if (is_array($arData)) {
    echo "Keys: " . implode(', ', array_keys($arData)) . "\n";
    
    if (isset($arData['features'])) {
        echo "\nfeatures type: " . gettype($arData['features']) . "\n";
        if (is_array($arData['features'])) {
            echo "features keys: " . implode(', ', array_keys($arData['features'])) . "\n";
            
            if (isset($arData['features']['employee'])) {
                echo "\nfeatures.employee type: " . gettype($arData['features']['employee']) . "\n";
                if (is_array($arData['features']['employee'])) {
                    echo "features.employee keys: " . implode(', ', array_keys($arData['features']['employee'])) . "\n";
                    if (isset($arData['features']['employee']['title'])) {
                        echo "features.employee.title value: " . $arData['features']['employee']['title'] . "\n";
                    }
                }
            }
        }
    }
}

echo "\n\n=== Using Laravel Trans ===\n";
echo "trans('home.features.employee.title'): " . trans('home.features.employee.title') . "\n";
echo "__('home.features.employee.title'): " . __('home.features.employee.title') . "\n";

// Check translator
$translator = app('translator');
echo "\nTranslator locale: " . $translator->getLocale() . "\n";
echo "Has translation: " . ($translator->has('home.features.employee.title') ? 'YES' : 'NO') . "\n";
