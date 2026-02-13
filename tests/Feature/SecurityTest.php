<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SecurityTest extends TestCase
{
    /**
     * Test security headers are present
     */
    public function test_security_headers_are_present()
    {
        $response = $this->get('/');

        $response->assertHeader('X-Frame-Options');
        $response->assertHeader('X-Content-Type-Options');
        $response->assertHeader('X-XSS-Protection');
        $response->assertHeader('Content-Security-Policy');
        $response->assertHeader('Referrer-Policy');
    }

    /**
     * Test CSRF protection
     */
    public function test_csrf_protection_is_enabled()
    {
        // Make a raw request without CSRF token using call() instead of post()
        $response = $this->call('POST', '/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ], [], [], [
            'HTTP_REFERER' => config('app.url'),
        ]);

        // Should redirect back or show error, not process the login
        $this->assertGuest();
    }

    /**
     * Test SQL injection protection
     */
    public function test_sql_injection_protection()
    {
        $response = $this->get('/?id=1\' OR \'1\'=\'1');
        
        $response->assertStatus(200);
        // Should not cause any SQL errors
    }

    /**
     * Test XSS protection
     */
    public function test_xss_protection()
    {
        $response = $this->get('/?search=<script>alert("XSS")</script>');
        
        $response->assertStatus(200);
        // Check that the malicious script is escaped, not that all scripts are removed
        $response->assertDontSee('<script>alert("XSS")</script>', false);
        $response->assertDontSee('alert("XSS")', false);
    }

    /**
     * Test directory traversal protection
     */
    public function test_directory_traversal_protection()
    {
        $response = $this->get('/../../etc/passwd');
        
        $response->assertStatus(404);
    }

    /**
     * Test sensitive files are not accessible
     */
    public function test_sensitive_files_not_accessible()
    {
        $sensitiveFiles = [
            '/.env',
            '/composer.json',
            '/composer.lock',
            '/.git/config',
            '/phpunit.xml',
        ];

        foreach ($sensitiveFiles as $file) {
            $response = $this->get($file);
            $response->assertStatus(404);
        }
    }
}
