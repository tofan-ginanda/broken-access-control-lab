<?php

namespace Tests\Feature\Secure;

use App\Models\AuditLog;
use App\Models\User;
use App\Providers\LabServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use RuntimeException;
use Tests\TestCase;

class SecureAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['lab.mode' => 'secure']);
    }

    public function test_guest_diarahkan_ke_login_saat_membuka_dashboard_dan_tiket_web(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/tickets')->assertRedirect('/login');
    }

    public function test_api_tanpa_token_menghasilkan_401(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_user_a_dapat_melihat_tiket_101_tetapi_tidak_tiket_102(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/tickets/101')->assertOk()->assertSee('Gangguan Akses Email');
        $this->actingAs($userA)->get('/tickets/102')->assertForbidden();
    }

    public function test_user_a_tidak_dapat_mengubah_tiket_102_atau_mengunduh_attachment_202(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->put('/tickets/102', [
            'title' => 'Diambil Alih',
            'description' => 'Percobaan horizontal privilege escalation.',
            'category' => 'Email',
            'priority' => 'high',
        ])->assertForbidden();

        $this->actingAs($userA)->get('/attachments/202/download')->assertForbidden();
        $this->assertDatabaseMissing('tickets', ['id' => 102, 'title' => 'Diambil Alih']);
    }

    public function test_user_a_tidak_dapat_melihat_atau_mengubah_profil_user_b(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/profiles/2')->assertForbidden();
        $this->actingAs($userA)->put('/profiles/2', ['name' => 'User B Diubah'])->assertForbidden();
        $this->assertDatabaseMissing('users', ['id' => 2, 'name' => 'User B Diubah']);
    }

    public function test_user_a_tidak_dapat_membuka_admin_users_atau_mengubah_role(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/admin/users')->assertForbidden();
        $this->actingAs($userA)->patch('/admin/users/2/role', ['role' => 'admin'])->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => 2, 'role' => 'user']);
    }

    public function test_user_a_tidak_dapat_mengubah_role_melalui_api_atau_mass_assignment(): void
    {
        Sanctum::actingAs(User::findOrFail(1));

        $this->putJson('/api/v1/me', ['name' => 'User A Baru', 'role' => 'admin'])
            ->assertUnprocessable();

        $this->patchJson('/api/v1/admin/users/2/role', ['role' => 'admin'])->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => 1, 'name' => 'User A', 'role' => 'user']);
        $this->assertDatabaseHas('users', ['id' => 2, 'role' => 'user']);
    }

    public function test_user_a_tidak_dapat_mengubah_field_sensitif_tiket(): void
    {
        Sanctum::actingAs(User::findOrFail(1));

        $this->putJson('/api/v1/tickets/101', [
            'owner_id' => 2,
            'assigned_staff_id' => 3,
            'status' => 'closed',
            'title' => 'Judul Aman',
        ])->assertUnprocessable();

        $this->assertDatabaseHas('tickets', [
            'id' => 101,
            'owner_id' => 1,
            'assigned_staff_id' => null,
            'status' => 'open',
            'title' => 'Gangguan Akses Email',
        ]);
    }

    public function test_staff_hanya_dapat_melihat_tiket_yang_ditugaskan_dan_tidak_mengubah_role(): void
    {
        $staff = User::findOrFail(3);

        $this->actingAs($staff)->get('/staff/tickets/103')->assertOk();
        $this->actingAs($staff)->get('/staff/tickets/101')->assertForbidden();
        $this->actingAs($staff)->patch('/admin/users/1/role', ['role' => 'admin'])->assertForbidden();
    }

    public function test_admin_dapat_melihat_pengguna_menugaskan_tiket_dan_tidak_menghapus_diri(): void
    {
        $admin = User::findOrFail(4);

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('User A');
        $this->actingAs($admin)->patch('/admin/tickets/101/assign', ['assigned_staff_id' => 3])->assertRedirect();
        $this->actingAs($admin)->delete('/admin/users/4')->assertForbidden();

        $this->assertDatabaseHas('tickets', ['id' => 101, 'assigned_staff_id' => 3, 'status' => 'assigned']);
        $this->assertDatabaseHas('users', ['id' => 4]);
    }

    public function test_user_tidak_melihat_komentar_internal_dan_banner_secure_tampil(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/tickets/103')
            ->assertOk()
            ->assertSee('SECURE LAB MODE')
            ->assertDontSee('Catatan penanganan');
    }

    public function test_form_user_tidak_menampilkan_role_dan_account_status_serta_error_pages_render(): void
    {
        $this->actingAs(User::findOrFail(1))->get('/profile')
            ->assertOk()
            ->assertDontSee('name="role"', false)
            ->assertDontSee('name="account_status"', false);

        $this->get('/missing-page')->assertNotFound()->assertSee('Data Tidak Ditemukan');
        $this->actingAs(User::findOrFail(1))->get('/admin/users')->assertForbidden()->assertSee('Akses Ditolak');
    }

    public function test_staff_ui_hanya_menampilkan_tiket_ditugaskan_dan_tidak_bisa_membuat_tiket(): void
    {
        $staff = User::findOrFail(3);

        $this->actingAs($staff)->get('/dashboard')
            ->assertOk()
            ->assertSee('Tiket Ditugaskan')
            ->assertDontSee('Tiket Saya')
            ->assertDontSee('Manajemen Pengguna');

        $this->actingAs($staff)->get('/tickets/create')->assertForbidden();
    }

    public function test_api_user_a_tidak_dapat_mengakses_attachment_202_melalui_endpoint_bola(): void
    {
        Sanctum::actingAs(User::findOrFail(1));

        $this->getJson('/api/v1/attachments/202')->assertForbidden();
    }

    public function test_audit_log_tidak_menyimpan_token_atau_password(): void
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'user_a@example.test',
            'password' => 'Password123!',
        ])->assertOk();

        $token = $response->json('token');
        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/me')->assertOk();

        $serializedLogs = AuditLog::query()->get()->toJson();
        $this->assertStringNotContainsString('Password123!', $serializedLogs);
        $this->assertStringNotContainsString($token, $serializedLogs);
    }

    public function test_vulnerable_mode_ditolak_pada_production(): void
    {
        $originalEnv = $this->app->environment();
        $this->app['env'] = 'production';
        config(['lab.mode' => 'vulnerable']);

        try {
            (new LabServiceProvider($this->app))->boot();
            $this->fail('Production tidak boleh menerima LAB_MODE vulnerable.');
        } catch (RuntimeException $exception) {
            $this->assertSame('LAB_MODE=vulnerable tidak boleh dijalankan pada APP_ENV=production.', $exception->getMessage());
        } finally {
            $this->app['env'] = $originalEnv;
            config(['lab.mode' => 'secure']);
        }
    }
}
