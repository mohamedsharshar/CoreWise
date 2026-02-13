<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" ';
        $sitemap .= 'xmlns:xhtml="http://www.w3.org/1999/xhtml" ';
        $sitemap .= 'xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';
        
        // Homepage with language alternates
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . url('/') . '</loc>';
        $sitemap .= '<lastmod>' . now()->toIso8601String() . '</lastmod>';
        $sitemap .= '<changefreq>daily</changefreq>';
        $sitemap .= '<priority>1.0</priority>';
        $sitemap .= '<xhtml:link rel="alternate" hreflang="ar" href="' . url('/') . '"/>';
        $sitemap .= '<xhtml:link rel="alternate" hreflang="en" href="' . url('/?lang=en') . '"/>';
        $sitemap .= '</url>';
        
        // Login page
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . route('login') . '</loc>';
        $sitemap .= '<lastmod>' . now()->toIso8601String() . '</lastmod>';
        $sitemap .= '<changefreq>monthly</changefreq>';
        $sitemap .= '<priority>0.8</priority>';
        $sitemap .= '</url>';
        
        // Register page
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . route('register') . '</loc>';
        $sitemap .= '<lastmod>' . now()->toIso8601String() . '</lastmod>';
        $sitemap .= '<changefreq>monthly</changefreq>';
        $sitemap .= '<priority>0.8</priority>';
        $sitemap .= '</url>';
        
        // Features page (if exists)
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . url('/#features') . '</loc>';
        $sitemap .= '<lastmod>' . now()->toIso8601String() . '</lastmod>';
        $sitemap .= '<changefreq>weekly</changefreq>';
        $sitemap .= '<priority>0.7</priority>';
        $sitemap .= '</url>';
        
        // Pricing page (if exists)
        $sitemap .= '<url>';
        $sitemap .= '<loc>' . url('/#pricing') . '</loc>';
        $sitemap .= '<lastmod>' . now()->toIso8601String() . '</lastmod>';
        $sitemap .= '<changefreq>weekly</changefreq>';
        $sitemap .= '<priority>0.7</priority>';
        $sitemap .= '</url>';
        
        $sitemap .= '</urlset>';
        
        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
