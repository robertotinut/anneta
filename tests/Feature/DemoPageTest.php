<?php

namespace Tests\Feature;

use Tests\TestCase;

class DemoPageTest extends TestCase
{
    /**
     * Test the demo page renders successfully via /demo path.
     */
    public function test_demo_page_renders_successfully(): void
    {
        $response = $this->get('/demo');

        $response->assertOk();
        $response->assertSee('Enterprise System Catalog', false);
        $response->assertSee('Stockora &amp; InventPro', false);
        $response->assertSee('Purchasely Enterprise', false);
        $response->assertSee('ANNETA Operational Suite', false);
    }

    /**
     * Test the demo page renders in Indonesian when locale is id.
     */
    public function test_demo_page_renders_in_indonesian(): void
    {
        $response = $this->withSession(['locale' => 'id'])->get('/demo');

        $response->assertOk();
        $response->assertSee('Katalog Sistem Teruji', false);
        $response->assertSee('Konsultasi Proyek', false);
        $response->assertSee('Manajemen Pergudangan &amp; Stok', false);
    }

    /**
     * Test the demo page responds on demo subdomain.
     */
    public function test_demo_page_responds_on_subdomain(): void
    {
        $domain = 'demo.'.config('anneta.website', 'anneta.cloud');
        $response = $this->get("http://{$domain}/");

        $response->assertOk();
        $response->assertSee('Enterprise System Catalog', false);
        $response->assertSee('ANNETA Operational Suite', false);
    }
}
