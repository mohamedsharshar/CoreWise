<?php

// Scans project for __('key') and trans('key') and compares against resources/lang/{en,ar}
$root = realpath(__DIR__.'/../../');

function findUsedKeys($root)
{
    $patterns = [
        '/__\(\s*[\'\"]([^\'\"]+)[\'\"]/i',
        '/trans\(\s*[\'\"]([^\'\"]+)[\'\"]/i',
    ];
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
    $used = [];
    foreach ($files as $f) {
        if (! $f->isFile()) {
            continue;
        }
        $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
        if (! in_array($ext, ['php', 'blade.php', 'html'])) {
            continue;
        }
        $path = $f->getPathname();
        // skip vendor
        if (strpos($path, DIRECTORY_SEPARATOR.'vendor'.DIRECTORY_SEPARATOR) !== false) {
            continue;
        }
        $content = @file_get_contents($path);
        if ($content === false) {
            continue;
        }
        foreach ($patterns as $p) {
            if (preg_match_all($p, $content, $m)) {
                foreach ($m[1] as $k) {
                    // ignore dynamic concatenations
                    if (strpos($k, '.') !== false || preg_match('/\$|\{|\}/', $k)) {
                        // keep as-is; many keys use dot notation which is valid
                    }
                    $used[$k] = true;
                }
            }
        }
    }

    return array_keys($used);
}

function loadLocaleKeys($dir)
{
    $files = glob($dir.'/*.php');
    $keys = [];
    foreach ($files as $file) {
        $arr = @include $file;
        if (! is_array($arr)) {
            continue;
        }
        $base = pathinfo($file, PATHINFO_FILENAME);
        $flat = [];
        $stack = [[$base, $arr]];
        while ($stack) {
            [$prefix, $value] = array_pop($stack);
            if (is_array($value)) {
                foreach ($value as $k => $v) {
                    $newKey = $prefix.'.'.$k;
                    if (is_array($v)) {
                        $stack[] = [$newKey, $v];
                    } else {
                        $flat[$newKey] = true;
                    }
                }
            }
        }
        $keys = array_merge($keys, array_keys($flat));
    }

    return $keys;
}

$used = findUsedKeys($root);
$en = loadLocaleKeys($root.'/resources/lang/en');
$ar = loadLocaleKeys($root.'/resources/lang/ar');

$enSet = array_flip($en);
$arSet = array_flip($ar);

$missingEn = [];
$missingAr = [];
foreach ($used as $k) {
    // skip dynamic ones that contain concatenation or variables like 'home.compliance.' . $market
    if (preg_match('/[\$\{\}]/', $k)) {
        continue;
    }
    if (! isset($enSet[$k])) {
        $missingEn[] = $k;
    }
    if (! isset($arSet[$k])) {
        $missingAr[] = $k;
    }
}

echo 'Used keys found: '.count($used).PHP_EOL;
echo 'Locale keys (EN): '.count($en)."\n";
echo 'Locale keys (AR): '.count($ar)."\n\n";

if (count($missingEn)) {
    echo "Missing in EN:\n";
    foreach (array_unique($missingEn) as $m) {
        echo " - $m\n";
    }
} else {
    echo "No missing keys in EN\n";
}

if (count($missingAr)) {
    echo "\nMissing in AR:\n";
    foreach (array_unique($missingAr) as $m) {
        echo " - $m\n";
    }
} else {
    echo "No missing keys in AR\n";
}

// write report
file_put_contents($root.'/storage/logs/missing_translations_report.txt', "Missing EN:\n".implode("\n", array_unique($missingEn))."\n\nMissing AR:\n".implode("\n", array_unique($missingAr)));

echo "\nReport written to storage/logs/missing_translations_report.txt\n";
