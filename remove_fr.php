<?php
$authDir = __DIR__ . '/resources/views/auth';
$files = glob($authDir . '/*.blade.php');
foreach ($files as $file) {
    $content = file_get_contents($file);
    // The exact string to remove is:
    // <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Français</option>
    // but there may be whitespace differences.
    $pattern = '/\s*<option value="fr"[^>]*>Français<\/option>/i';
    $newContent = preg_replace($pattern, '', $content);
    if ($content !== $newContent) {
        file_put_contents($file, $newContent);
        echo "Updated $file\n";
    }
}
