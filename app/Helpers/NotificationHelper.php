<?php

namespace App\Helpers;

use App\Models\Notification;

class NotificationHelper
{
    public static function create($userId, $type, $title, $message, $icon = null, $link = null, $data = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon ?? self::getDefaultIcon($type),
            'link' => $link,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    public static function success($userId, $title, $message, $link = null)
    {
        return self::create($userId, 'success', $title, $message, 'fa-solid fa-check-circle', $link);
    }

    public static function error($userId, $title, $message, $link = null)
    {
        return self::create($userId, 'error', $title, $message, 'fa-solid fa-times-circle', $link);
    }

    public static function warning($userId, $title, $message, $link = null)
    {
        return self::create($userId, 'warning', $title, $message, 'fa-solid fa-exclamation-triangle', $link);
    }

    public static function info($userId, $title, $message, $link = null)
    {
        return self::create($userId, 'info', $title, $message, 'fa-solid fa-info-circle', $link);
    }

    private static function getDefaultIcon($type)
    {
        return match ($type) {
            'success' => 'fa-solid fa-check-circle',
            'error' => 'fa-solid fa-times-circle',
            'warning' => 'fa-solid fa-exclamation-triangle',
            'info' => 'fa-solid fa-info-circle',
            default => 'fa-solid fa-bell',
        };
    }
}
