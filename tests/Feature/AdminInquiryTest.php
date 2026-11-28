<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInquiryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test unauthenticated user is redirected to login when visiting admin portal.
     */
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $response = $this->get('/admin/inquiries');

        $response->assertRedirect('/admin/login');
    }

    /**
     * Test admin can view the login form.
     */
    public function test_admin_login_page_renders_successfully(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('Inquiries Admin Portal', false);
    }

    /**
     * Test successful login with valid credentials.
     */
    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@anneta.cloud',
            'password' => bcrypt('AnnetaAdmin2026!'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@anneta.cloud',
            'password' => 'AnnetaAdmin2026!',
        ]);

        $response->assertRedirect('/admin/inquiries');
        $this->assertAuthenticatedAs($admin);
    }

    /**
     * Test login failure with invalid password.
     */
    public function test_admin_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@anneta.cloud',
            'password' => bcrypt('AnnetaAdmin2026!'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => 'admin@anneta.cloud',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test admin can view inquiries list and metrics.
     */
    public function test_admin_can_view_inquiries_list(): void
    {
        $admin = User::factory()->create();

        $inquiry1 = Inquiry::factory()->create([
            'name' => 'Budi Santoso',
            'company' => 'PT Maju Bersama',
            'status' => 'new',
        ]);

        $inquiry2 = Inquiry::factory()->contacted()->create([
            'name' => 'Hendrawan Pratama',
            'company' => 'CV Karya Manufaktur',
        ]);

        $response = $this->actingAs($admin)->get('/admin/inquiries');

        $response->assertOk();
        $response->assertSee('Budi Santoso', false);
        $response->assertSee('PT Maju Bersama', false);
        $response->assertSee('Hendrawan Pratama', false);
        $response->assertSee('CV Karya Manufaktur', false);
    }

    /**
     * Test admin can filter inquiries by status.
     */
    public function test_admin_can_filter_inquiries_by_status(): void
    {
        $admin = User::factory()->create();

        Inquiry::factory()->create([
            'name' => 'Klien Baru',
            'status' => 'new',
        ]);

        Inquiry::factory()->contacted()->create([
            'name' => 'Klien Lama',
        ]);

        $response = $this->actingAs($admin)->get('/admin/inquiries?status=new');

        $response->assertOk();
        $response->assertSee('Klien Baru', false);
        $response->assertDontSee('Klien Lama', false);
    }

    /**
     * Test admin can search inquiries by keyword.
     */
    public function test_admin_can_search_inquiries(): void
    {
        $admin = User::factory()->create();

        Inquiry::factory()->create([
            'name' => 'Spesifik Warehouse',
            'company' => 'PT Logistik Khusus',
        ]);

        Inquiry::factory()->create([
            'name' => 'Joko Widodo',
            'company' => 'CV Lain',
        ]);

        $response = $this->actingAs($admin)->get('/admin/inquiries?q=Logistik+Khusus');

        $response->assertOk();
        $response->assertSee('Spesifik Warehouse', false);
        $response->assertDontSee('CV Lain', false);
    }

    /**
     * Test admin can view inquiry details.
     */
    public function test_admin_can_view_inquiry_detail(): void
    {
        $admin = User::factory()->create();

        $inquiry = Inquiry::factory()->create([
            'name' => 'Rahmat Hidayat',
            'message' => 'Detail lengkap kebutuhan ERP inventory kami.',
        ]);

        $response = $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->id}");

        $response->assertOk();
        $response->assertSee('Rahmat Hidayat', false);
        $response->assertSee('Detail lengkap kebutuhan ERP inventory kami.', false);
    }

    /**
     * Test admin can update inquiry status and notes.
     */
    public function test_admin_can_update_inquiry_status_and_notes(): void
    {
        $admin = User::factory()->create();

        $inquiry = Inquiry::factory()->create([
            'status' => 'new',
            'notes' => null,
        ]);

        $response = $this->actingAs($admin)->patch("/admin/inquiries/{$inquiry->id}", [
            'status' => 'contacted',
            'notes' => 'Sudah ditelepon, sedang kirim penawaran.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
            'notes' => 'Sudah ditelepon, sedang kirim penawaran.',
        ]);
    }

    /**
     * Test admin can delete an inquiry.
     */
    public function test_admin_can_delete_inquiry(): void
    {
        $admin = User::factory()->create();

        $inquiry = Inquiry::factory()->create();

        $response = $this->actingAs($admin)->delete("/admin/inquiries/{$inquiry->id}");

        $response->assertRedirect('/admin/inquiries');
        $this->assertDatabaseMissing('inquiries', [
            'id' => $inquiry->id,
        ]);
    }

    /**
     * Test admin logout.
     */
    public function test_admin_can_logout(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post('/admin/logout');

        $response->assertRedirect('/admin/login');
        $this->assertGuest();
    }
}
