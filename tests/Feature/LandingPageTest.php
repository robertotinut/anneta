<?php

namespace Tests\Feature;

use App\Support\Anneta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the landing page loads successfully with proper status and metadata.
     */
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('ANNETA Technologies', false);
        $response->assertSee('Engineering', false);
        $response->assertSee('Better Business.', false);
        $response->assertSee('Custom software solutions designed to simplify operations', false);
    }

    /**
     * Test switching locale to Indonesian displays Indonesian content.
     */
    public function test_landing_page_renders_in_indonesian(): void
    {
        $response = $this->withSession(['locale' => 'id'])->get('/');

        $response->assertOk();
        $response->assertSee('Membangun Sistem,', false);
        $response->assertSee('Memajukan Bisnis.', false);
        $response->assertSee('Bisnis Anda Berhak Memiliki Sistem yang Lebih Baik.', false);
        $response->assertSee('Pengembangan Software Kustom', false);
        $response->assertSee('Sistem Inventaris &amp; Pergudangan', false);
        $response->assertSee('Konsultasi Proyek', false);
    }

    /**
     * Test locale switch endpoint redirects back and persists in session.
     */
    public function test_locale_switch_endpoint(): void
    {
        $response = $this->get('/lang/id');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'id');

        $responseEn = $this->get('/lang/en');
        $responseEn->assertRedirect();
        $responseEn->assertSessionHas('locale', 'en');
    }

    /**
     * Test the landing page displays all 5 business challenges.
     */
    public function test_landing_page_displays_all_five_business_challenges(): void
    {
        $response = $this->get('/');

        $response->assertSee('Disconnected business processes.', false);
        $response->assertSee('Manual and repetitive administrative work.', false);
        $response->assertSee('Difficulty monitoring inventory and operations.', false);
        $response->assertSee('Scattered data and inefficient reporting.', false);
        $response->assertSee('Systems that no longer support business growth.', false);
    }

    /**
     * Test the landing page displays all 6 core business services.
     */
    public function test_landing_page_displays_all_six_services(): void
    {
        $response = $this->get('/');

        $response->assertSee('Custom Software Development', false);
        $response->assertSee('Inventory & Warehouse Management', false);
        $response->assertSee('Purchasing Management Systems', false);
        $response->assertSee('Production Management Systems', false);
        $response->assertSee('Business Process Automation', false);
        $response->assertSee('Web Application Development', false);
    }

    /**
     * Test the landing page displays all 3 core featured solutions.
     */
    public function test_landing_page_displays_featured_solutions(): void
    {
        $response = $this->get('/');

        $response->assertSee('Inventory & Warehouse Systems', false);
        $response->assertSee('Purchasing & Procurement Systems', false);
        $response->assertSee('Production & Operational Systems', false);
    }

    /**
     * Test the landing page displays the 4 process steps.
     */
    public function test_landing_page_displays_four_process_steps(): void
    {
        $response = $this->get('/');

        $response->assertSee('Discovery', false);
        $response->assertSee('Planning', false);
        $response->assertSee('Development', false);
        $response->assertSee('Deployment & Support', false);
    }

    /**
     * Test the landing page renders the WhatsApp and contact information correctly.
     */
    public function test_landing_page_has_valid_whatsapp_cta(): void
    {
        $response = $this->get('/');

        $whatsappUrl = Anneta::whatsappUrl();
        $this->assertNotEmpty($whatsappUrl);
        $this->assertStringContainsString('wa.me/6285854543488', $whatsappUrl);
        $this->assertSame('+62 858-5454-3488', Anneta::phoneDisplay());

        $response->assertSee('Start a Conversation', false);
        $response->assertSee(Anneta::phoneDisplay(), false);
        $response->assertSee(Anneta::email(), false);
        $response->assertSee(Anneta::website(), false);
    }

    /**
     * Test successful project inquiry submission redirects with flash data and pre-filled WhatsApp link.
     */
    public function test_project_inquiry_submission_success(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Bersama',
            'whatsapp' => '+6285854543488',
            'service' => 'Inventory & Warehouse Management',
            'budget' => '1 - 3 Months',
            'message' => 'We need custom software to synchronize warehouse stock across Surabaya and Jakarta.',
        ];

        $response = $this->post('/inquiry', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('inquiry_success');
        $response->assertSessionHas('inquiry_whatsapp_url');

        $waUrl = session('inquiry_whatsapp_url');
        $this->assertStringContainsString('6285854543488', $waUrl);

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Bersama',
            'whatsapp' => '+6285854543488',
            'service' => 'Inventory & Warehouse Management',
            'budget' => '1 - 3 Months',
            'status' => 'new',
        ]);
    }

    /**
     * Test project inquiry submission in Indonesian locale provides Indonesian success and WhatsApp message.
     */
    public function test_project_inquiry_submission_in_indonesian(): void
    {
        $payload = [
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Bersama',
            'whatsapp' => '+6285854543488',
            'service' => 'Inventory & Warehouse Management',
            'budget' => '1 - 3 Months',
            'message' => 'Butuh sistem inventaris dan pergudangan terintegrasi.',
        ];

        $response = $this->withSession(['locale' => 'id'])->post('/inquiry', $payload);

        $response->assertRedirect();
        $response->assertSessionHas('inquiry_success');
        $this->assertStringContainsString('Terima kasih!', session('inquiry_success'));

        $waUrl = session('inquiry_whatsapp_url');
        $this->assertStringContainsString('Halo%20ANNETA%20Technologies', $waUrl);

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Budi Santoso',
            'locale' => 'id',
            'status' => 'new',
        ]);
    }

    /**
     * Test validation failure on inquiry submission when required fields are missing.
     */
    public function test_project_inquiry_validation_failure(): void
    {
        $response = $this->post('/inquiry', []);

        $response->assertSessionHasErrors(['name', 'whatsapp', 'message']);
    }
}
