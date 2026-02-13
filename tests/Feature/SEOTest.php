<?php

namespace Tests\Feature;

use Tests\TestCase;

class SEOTest extends TestCase
{
    /**
     * Test homepage has proper meta tags
     */
    public function test_homepage_has_meta_tags()
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('<meta name="description"', false);
        $response->assertSee('<meta name="keywords"', false);
        $response->assertSee('<meta property="og:title"', false);
        $response->assertSee('<meta property="og:description"', false);
        $response->assertSee('<meta name="twitter:card"', false);
    }

    /**
     * Test canonical URL is present
     */
    public function test_canonical_url_present()
    {
        $response = $this->get('/');
        
        $response->assertSee('<link rel="canonical"', false);
    }

    /**
     * Test structured data is present
     */
    public function test_structured_data_present()
    {
        $response = $this->get('/');
        
        $response->assertSee('application/ld+json', false);
        $response->assertSee('@context', false);
        $response->assertSee('schema.org', false);
    }

    /**
     * Test robots.txt exists
     */
    public function test_robots_txt_exists()
    {
        $response = $this->get('/robots.txt');
        
        $response->assertStatus(200);
        $response->assertSee('User-agent');
        $response->assertSee('Sitemap');
    }

    /**
     * Test sitemap.xml exists
     */
    public function test_sitemap_exists()
    {
        $response = $this->get('/sitemap.xml');
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<?xml', false);
        $response->assertSee('<urlset', false);
    }

    /**
     * Test page titles are unique and descriptive
     */
    public function test_page_titles_are_descriptive()
    {
        $response = $this->get('/');
        
        $response->assertSee('<title>', false);
        $response->assertDontSee('<title></title>', false);
    }

    /**
     * Test images have alt attributes
     */
    public function test_images_have_alt_attributes()
    {
        $response = $this->get('/');
        
        $content = $response->getContent();
        
        // Check that images have alt attributes
        preg_match_all('/<img[^>]+>/i', $content, $images);
        
        foreach ($images[0] as $img) {
            $this->assertStringContainsString('alt=', $img, 'Image missing alt attribute: ' . $img);
        }
    }
}
