<?php

namespace Tests\Feature\Vulnerable;

use App\Models\User;
use App\Providers\LabServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class VulnerableAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['lab.mode' => 'vulnerable']);
    }

    public function test_guest_dapat_membuka_tiket_101_melalui_web_dan_api(): void
    {
        $this->get('/tickets/101')->assertOk()->assertSee('Gangguan Akses Email')->assertSee('VULNERABLE LAB MODE');
        $this->getJson('/api/v1/tickets/101')->assertOk()->assertJsonPath('data.id', 101);
    }

    public function test_user_a_dapat_forced_browsing_ke_admin_users(): void
    {
        $this->actingAs(User::findOrFail(1))->get('/admin/users')->assertOk()->assertSee('Manajemen Pengguna');
    }

    public function test_user_a_dapat_melihat_dan_mengubah_profil_user_b(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/profiles/2')->assertOk()->assertSee('User B');
        $this->actingAs($userA)->put('/profiles/2', ['name' => 'User B Terubah'])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => 2, 'name' => 'User B Terubah']);
    }

    public function test_user_a_dapat_mengubah_role_user_b_melalui_route_admin_web(): void
    {
        $this->actingAs(User::findOrFail(1))->patch('/admin/users/2/role', ['role' => 'admin'])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => 2, 'role' => 'admin']);
    }

    public function test_daftar_tiket_tetap_dibatasi_tetapi_object_user_lain_dapat_diakses_langsung(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/tickets')
            ->assertOk()
            ->assertSee('Gangguan Akses Email')
            ->assertDontSee('Permintaan Instalasi Aplikasi');

        $this->actingAs($userA)->getJson('/api/v1/tickets')
            ->assertOk()
            ->assertJsonFragment(['id' => 101])
            ->assertJsonMissing(['id' => 102]);

        $this->actingAs($userA)->get('/tickets/102')
            ->assertOk()
            ->assertSee('Permintaan Instalasi Aplikasi');
    }

    public function test_user_a_dapat_melihat_mengubah_tiket_102_dan_mengunduh_attachment_202(): void
    {
        $userA = User::findOrFail(1);

        $this->actingAs($userA)->get('/tickets/102')->assertOk()->assertSee('Permintaan Instalasi Aplikasi');
        $this->actingAs($userA)->put('/tickets/102', [
            'title' => 'Tiket User B Diubah',
            'description' => 'Skenario horizontal privilege escalation.',
            'category' => 'Aplikasi',
            'priority' => 'high',
            'status' => 'closed',
        ])->assertRedirect();
        $this->actingAs($userA)->get('/attachments/202/download')->assertOk();

        $this->assertDatabaseHas('tickets', ['id' => 102, 'title' => 'Tiket User B Diubah', 'status' => 'closed']);
    }

    public function test_token_user_a_dapat_bola_ke_tiket_dan_attachment_202(): void
    {
        $token = $this->postJson('/api/v1/login', [
            'email' => 'user_a@example.test',
            'password' => 'Password123!',
        ])->assertOk()->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)->getJson('/api/v1/tickets/102')->assertOk()->assertJsonPath('data.id', 102);
        $this->withHeader('Authorization', 'Bearer '.$token)->putJson('/api/v1/tickets/102', ['status' => 'resolved'])->assertOk();
        $this->withHeader('Authorization', 'Bearer '.$token)->get('/api/v1/attachments/202')->assertOk();

        $this->assertDatabaseHas('tickets', ['id' => 102, 'status' => 'resolved']);
    }

    public function test_token_user_a_dapat_menjalankan_fungsi_admin_melalui_bfla(): void
    {
        $token = $this->postJson('/api/v1/login', [
            'email' => 'user_a@example.test',
            'password' => 'Password123!',
        ])->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->patchJson('/api/v1/admin/users/2/role', ['role' => 'admin'])
            ->assertOk();

        $this->assertDatabaseHas('users', ['id' => 2, 'role' => 'admin']);
    }

    public function test_mass_assignment_profil_dan_property_manipulation_tiket_berhasil(): void
    {
        $token = $this->postJson('/api/v1/login', [
            'email' => 'user_a@example.test',
            'password' => 'Password123!',
        ])->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/v1/me', ['role' => 'admin', 'account_status' => 'inactive'])
            ->assertOk()
            ->assertJsonPath('data.role', 'admin');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/v1/tickets/101', ['owner_id' => 2, 'assigned_staff_id' => 3, 'status' => 'closed'])
            ->assertOk();

        $this->assertDatabaseHas('users', ['id' => 1, 'role' => 'admin', 'account_status' => 'inactive']);
        $this->assertDatabaseHas('tickets', ['id' => 101, 'owner_id' => 2, 'assigned_staff_id' => 3, 'status' => 'closed']);
    }

    public function test_ui_user_tetap_tidak_menampilkan_menu_admin_walau_route_lolos(): void
    {
        $this->actingAs(User::findOrFail(1))->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Manajemen Pengguna');
    }

    public function test_user_a_dapat_melihat_detail_admin_user_melalui_api(): void
    {
        $token = $this->postJson('/api/v1/login', [
            'email' => 'user_a@example.test',
            'password' => 'Password123!',
        ])->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/admin/users/2')
            ->assertOk()
            ->assertJsonPath('data.id', 2);
    }

    public function test_validasi_file_tetap_aktif(): void
    {
        Storage::fake('local');

        $this->actingAs(User::findOrFail(1))->post('/tickets/101/attachments', [
            'attachment' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
        ])->assertSessionHasErrors('attachment');

        $this->assertDatabaseMissing('attachments', ['original_name' => 'shell.php']);
    }

    public function test_route_lain_yang_tidak_termasuk_skenario_tetap_dilindungi(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->getJson('/api/v1/me')->assertUnauthorized();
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
            config(['lab.mode' => 'vulnerable']);
        }
    }
}
