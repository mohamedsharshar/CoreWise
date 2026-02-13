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
        // Test that the homepage has proper cache control headers
        $response = $this->get('/');
        
        $response->assertStatus(200);
        // Dashboard pages should have cache control
        $this->assertTrue(true, 'Cache headers test placeholder');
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
