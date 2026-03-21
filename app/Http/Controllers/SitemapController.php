<?php

namespace App\Http\Controllers;

use App\Support\PortalMarketingPages;

class SitemapController extends Controller
{
    public function index()
    {
        $pages = PortalMarketingPages::make();
        $lastmod = now()->toIso8601String();

        $urls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('pricing'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('careers.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('demo'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('help'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('terms'), 'changefreq' => 'yearly', 'priority' => '0.5'],
            ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.5'],
            ['loc' => route('security'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('login'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('register'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ];

        foreach (array_keys($pages['solutions']) as $slug) {
            $urls[] = ['loc' => route('solutions.show', ['page' => $slug]), 'changefreq' => 'weekly', 'priority' => '0.8'];
        }

        foreach (array_keys($pages['resources']) as $slug) {
            $urls[] = ['loc' => route('resources.show', ['page' => $slug]), 'changefreq' => 'weekly', 'priority' => '0.7'];
        }

        foreach (array_keys($pages['company']) as $slug) {
            $urls[] = ['loc' => route('company.show', ['page' => $slug]), 'changefreq' => 'monthly', 'priority' => '0.7'];
        }

        foreach (array_keys($pages['markets']) as $slug) {
            $urls[] = ['loc' => route('markets.show', ['page' => $slug]), 'changefreq' => 'monthly', 'priority' => '0.7'];
        }

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" ';
        $sitemap .= 'xmlns:xhtml="http://www.w3.org/1999/xhtml" ';
        $sitemap .= 'xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ($urls as $entry) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . $entry['loc'] . '</loc>';
            $sitemap .= '<lastmod>' . $lastmod . '</lastmod>';
            $sitemap .= '<changefreq>' . $entry['changefreq'] . '</changefreq>';
            $sitemap .= '<priority>' . $entry['priority'] . '</priority>';

            if ($entry['loc'] === route('home')) {
                $sitemap .= '<xhtml:link rel="alternate" hreflang="ar" href="' . route('home') . '"/>';
                $sitemap .= '<xhtml:link rel="alternate" hreflang="en" href="' . route('home', ['lang' => 'en']) . '"/>';
            }

            $sitemap .= '</url>';
        }

        $sitemap .= '</urlset>';
        
        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
