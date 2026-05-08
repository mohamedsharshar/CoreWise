<?php
    $iconMap = [
        'pdf' => ['icon' => 'fa-file-pdf', 'color' => '#EF4444', 'bg' => '#FEE2E2'],
        'doc' => ['icon' => 'fa-file-word', 'color' => '#3B82F6', 'bg' => '#DBEAFE'],
        'docx' => ['icon' => 'fa-file-word', 'color' => '#3B82F6', 'bg' => '#DBEAFE'],
        'xls' => ['icon' => 'fa-file-excel', 'color' => '#10B981', 'bg' => '#D1FAE5'],
        'xlsx' => ['icon' => 'fa-file-excel', 'color' => '#10B981', 'bg' => '#D1FAE5'],
        'ppt' => ['icon' => 'fa-file-powerpoint', 'color' => '#F97316', 'bg' => '#FFEDD5'],
        'pptx' => ['icon' => 'fa-file-powerpoint', 'color' => '#F97316', 'bg' => '#FFEDD5'],
        'txt' => ['icon' => 'fa-file-lines', 'color' => '#6B7280', 'bg' => '#F3F4F6'],
        'png' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'jpg' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'jpeg' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'gif' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'webp' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'svg' => ['icon' => 'fa-file-image', 'color' => '#8B5CF6', 'bg' => '#EDE9FE'],
        'zip' => ['icon' => 'fa-file-zipper', 'color' => '#FBBF24', 'bg' => '#FEF3C7'],
        'rar' => ['icon' => 'fa-file-zipper', 'color' => '#FBBF24', 'bg' => '#FEF3C7'],
        '7z' => ['icon' => 'fa-file-zipper', 'color' => '#FBBF24', 'bg' => '#FEF3C7'],
        'mp4' => ['icon' => 'fa-file-video', 'color' => '#EC4899', 'bg' => '#FCE7F3'],
        'mov' => ['icon' => 'fa-file-video', 'color' => '#EC4899', 'bg' => '#FCE7F3'],
        'avi' => ['icon' => 'fa-file-video', 'color' => '#EC4899', 'bg' => '#FCE7F3'],
        'mp3' => ['icon' => 'fa-file-audio', 'color' => '#14B8A6', 'bg' => '#CCFBF1'],
        'wav' => ['icon' => 'fa-file-audio', 'color' => '#14B8A6', 'bg' => '#CCFBF1'],
    ];
    $default = ['icon' => 'fa-file', 'color' => '#9CA3AF', 'bg' => '#F9FAFB'];
    $typeKey = strtolower($type ?? '');
    $iconData = $iconMap[$typeKey] ?? $default;
?>

<div class="w-16 h-20 rounded-lg flex items-center justify-center" style="background-color: <?php echo e($iconData['bg']); ?>">
    <i class="fa-solid <?php echo e($iconData['icon']); ?> text-3xl" style="color: <?php echo e($iconData['color']); ?>"></i>
</div>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/documents/partials/file-icon.blade.php ENDPATH**/ ?>