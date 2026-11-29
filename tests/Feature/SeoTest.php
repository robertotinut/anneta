<?php

namespace Tests\Feature;

use Tests\TestCase;

class SeoTest extends TestCase
{
    /**
     * Test robots.txt contains proper directives and sitemap URL.
     */
    public function test_robots_txt_is_properly_configured(): void
    {
        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);

        $content = file_get_contents($robotsPath);
        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Sitemap: https://anneta.cloud/sitemap.xml', $content);
    }

    /**
     * Test sitemap.xml returns valid XML and contains essential URLs.
     */
    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('xml', $response->headers->get('Content-Type'));
        $response->assertSee('https://anneta.cloud/', false);
        $response->assertSee('https://anneta.cloud/demo', false);
        $response->assertSee('hreflang="id"', false);
        $response->assertSee('hreflang="en"', false);
    }

    /**
     * Test homepage renders Open Graph, Twitter cards, and Schema.org JSON-LD.
     */
    public function test_homepage_renders_rich_seo_meta_tags(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('meta name="description"', false);
        $response->assertSee('meta property="og:image"', false);
        $response->assertSee('og-image.jpg', false);
        $response->assertSee('meta name="twitter:card" content="summary_large_image"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('ANNETA Technologies', false);
        $response->assertSee('"@type": "Organization"', false);
    }

    /**
     * Test demo page renders canonical and ItemList schema.
     */
    public function test_demo_page_renders_rich_seo_meta_tags(): void
    {
        $response = $this->get('/demo');

        $response->assertOk();
        $response->assertSee('link rel="canonical" href="https://anneta.cloud/demo"', false);
        $response->assertSee('meta property="og:image"', false);
        $response->assertSee('"@type": "ItemList"', false);
        $response->assertSee('Stockora & InventPro', false);
        $response->assertSee('Purchasely Enterprise', false);
    }
}
