<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee('Kata sandi');
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_dapat_login_dan_logout(): void
    {
        $user = User::factory()->admin()->create([
            'password' => 'password-rahasia',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password-rahasia',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);

        $logout = $this->post('/logout');

        $logout->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_gagal_dengan_kredensial_salah(): void
    {
        $user = User::factory()->create([
            'password' => 'password-benar',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi(): void
    {
        $user = User::factory()->create([
            'password' => 'password-benar',
        ]);

        $key = strtolower($user->email).'|127.0.0.1';
        RateLimiter::clear($key);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'salah',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            (string) session('errors')->first('email')
        );
    }

    public function test_editor_mendapat_403_pada_rute_khusus_admin(): void
    {
        Route::middleware(['auth', 'role:admin'])->get('/_test/admin-only', fn () => 'ok');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/_test/admin-only')->assertForbidden();
    }

    public function test_admin_dapat_mengakses_rute_khusus_admin(): void
    {
        Route::middleware(['auth', 'role:admin'])->get('/_test/admin-only-ok', fn () => 'ok');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/_test/admin-only-ok')->assertOk();
    }
}
