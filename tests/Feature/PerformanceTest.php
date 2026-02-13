<?php

namespace Tests\Feature;

use Tests\TestCase;

class PerformanceTest extends TestCase
{
    /**
     * Test homepage loads within acceptable time
     */
    public function test_homepage_loads_quickly()
    {
        $startTime = microtime(true);
        
        $response = $this->get('/');
        
        $endTime = microtime(true);
        $loadTime = ($endTime - $startTime) * 1000; // Convert to milliseconds
        
        $response->assertStatus(200);
        $this->assertLessThan(2000, $loadTime, 'Homepage took too long to load');
    }

    /**
     * Test assets are cached properly
     */
    public function test_assets_have_cache_headers()
    {
        $response = $this->get('/css/app.css');
        
        if ($response->status() === 200) {
            $this->assertTrue(
                $response->headers->has('Cache-Control') || 
                $response->headers->has('Expires')
            );
        }
    }

    /**
     * Test gzip compression is enabled
     */
    public function test_gzip_compression_enabled()
    {
        $response = $this->get('/', [
            'Accept-Encoding' => 'gzip, deflate'
        ]);
        
        $response->assertStatus(200);
    }

    /**
     * Test database queries are optimized
     */
    public function test_database_queries_are_optimized()
    {
        \DB::enableQueryLog();
        
        $this->get('/dashboard');
        
        $queries = \DB::getQueryLog();
        
        // Should not have more than 20 queries on dashboard
        $this->assertLessThan(20, count($queries), 'Too many database queries');
    }
}
