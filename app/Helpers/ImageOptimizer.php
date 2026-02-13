<?php

namespace App\Helpers;

class ImageOptimizer
{
    /**
     * Generate responsive image srcset
     */
    public static function generateSrcset($imagePath, $sizes = [320, 640, 768, 1024, 1280])
    {
        $srcset = [];
        foreach ($sizes as $size) {
            $srcset[] = asset($imagePath) . " {$size}w";
        }
        return implode(', ', $srcset);
    }

    /**
     * Get optimized image URL with lazy loading attributes
     */
    public static function lazyLoadAttributes($imagePath, $alt = '')
    {
        return [
            'src' => asset('images/placeholder.svg'),
            'data-src' => asset($imagePath),
            'alt' => $alt,
            'loading' => 'lazy',
            'decoding' => 'async',
        ];
    }

    /**
     * Generate WebP version path
     */
    public static function getWebPPath($imagePath)
    {
        $pathInfo = pathinfo($imagePath);
        return $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
    }
}
