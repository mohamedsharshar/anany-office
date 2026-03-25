<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_xml(): void
    {
        $response = $this->get('/sitemap.xml');
        
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
    }

    public function test_sitemap_contains_required_urls(): void
    {
        $response = $this->get('/sitemap.xml');
        
        $response->assertStatus(200);
        $response->assertSee('<loc>' . url('/') . '</loc>', false);
        $response->assertSee('<loc>' . url('/about') . '</loc>', false);
        $response->assertSee('<loc>' . url('/contact') . '</loc>', false);
    }

    public function test_robots_txt_file_exists(): void
    {
        // robots.txt is served directly by the web server, not Laravel
        // So we just check if the file exists in the public directory
        $this->assertFileExists(public_path('robots.txt'));
        
        $content = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('User-agent:', $content);
        $this->assertStringContainsString('Sitemap:', $content);
    }

    public function test_home_page_has_meta_tags(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('meta name="description"', false);
        $response->assertSee('meta property="og:title"', false);
        $response->assertSee('meta property="og:description"', false);
    }

    public function test_home_page_has_structured_data(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('@context', false);
        $response->assertSee('schema.org', false);
    }

    public function test_home_page_uses_primary_logo_for_branding_meta(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(\App\Support\SiteBranding::logoUrl(), false);
        $response->assertDontSee('images/logo.png', false);
        $response->assertDontSee('images/og-image.jpg', false);
    }

    public function test_pages_have_canonical_url(): void
    {
        $response = $this->get('/');
        
        $response->assertStatus(200);
        $response->assertSee('rel="canonical"', false);
    }
}
