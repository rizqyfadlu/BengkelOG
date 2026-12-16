<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\PasswordResetTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_accepts_uppercase_anywhere_and_rejects_missing_complexity(): void
    {
        $weakResponse = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budisantoso@gmail.com',
            'phone' => '081234500001',
            'password' => 'lowercase123',
            'password_confirmation' => 'lowercase123',
        ]);

        $weakResponse->assertSessionHasErrors('password');
        $this->assertStringNotContainsString(
            'kapital di awal',
            session('errors')->first('password')
        );

        $validResponse = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budisantoso@gmail.com',
            'phone' => '081234500001',
            'password' => 'motor2026A',
            'password_confirmation' => 'motor2026A',
        ]);

        $validResponse->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'budisantoso@gmail.com']);
    }

    public function test_forgot_password_token_endpoint_validates_email_and_binds_password_hash(): void
    {
        $this->freezeTime();

        $this->postJson(route('password.token'), [
            'email' => 'tidakada@gmail.com',
        ])->assertStatus(422);

        $user = User::create([
            'name' => 'Rizqy Pratama',
            'email' => 'rizqypratama@gmail.com',
            'phone' => '6281234500002',
            'password' => Hash::make('AwalPass1'),
            'role' => 'user',
        ]);

        $response = $this->postJson(route('password.token'), [
            'email' => '  RizqyPratama@gmail.com ',
        ]);

        $expectedExpires = now()->addMinutes(30)->timestamp;

        $response->assertOk()
            ->assertJsonStructure(['token', 'expires', 'name'])
            ->assertJson([
                'expires' => $expectedExpires,
                'name' => 'Rizqy Pratama',
            ]);

        $expected = hash_hmac(
            'sha256',
            strtolower(trim($user->email)) . '|' . $expectedExpires . '|' . $user->password,
            (string) config('app.key')
        );

        $this->assertSame($expected, $response->json('token'));
    }

    public function test_reset_password_link_becomes_invalid_immediately_after_password_reset(): void
    {
        $user = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andiwijaya@gmail.com',
            'phone' => '6281234500003',
            'password' => Hash::make('AwalPass1'),
            'role' => 'user',
        ]);

        $tokenService = app(PasswordResetTokenService::class);
        $expires = $tokenService->generateExpiresTimestamp();
        $token = $tokenService->generate($user, $expires);

        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
        ]))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru')
            ->assertSee('name="expires" value="' . $expires . '"', false);

        // Tampered expires parameter must be rejected on both GET and POST
        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $expires + 60,
            'token' => $token,
        ]))
            ->assertOk()
            ->assertSee('Tautan Reset Tidak Valid atau Kedaluwarsa');

        $this->post(route('password.update'), [
            'email' => $user->email,
            'expires' => $expires + 60,
            'token' => $token,
            'password' => 'sandiBaru9',
            'password_confirmation' => 'sandiBaru9',
        ])->assertStatus(403);

        $this->post(route('password.update'), [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
            'password' => 'sandiBaru9',
            'password_confirmation' => 'sandiBaru9',
        ])->assertRedirect(route('login'));

        $user->refresh();
        $this->assertTrue(Hash::check('sandiBaru9', $user->password));

        $resetAudit = AuditLog::latest('id')->first();
        $this->assertNotNull($resetAudit);
        $this->assertSame($user->id, $resetAudit->user_id);
        $this->assertSame(User::class, $resetAudit->auditable_type);
        $this->assertSame($user->id, $resetAudit->auditable_id);
        $this->assertStringContainsString('Mengatur ulang kata sandi via tautan email', $resetAudit->action);
        $this->assertNull($resetAudit->old_values);
        $this->assertNull($resetAudit->new_values);
        $this->assertStringNotContainsString('sandiBaru9', $resetAudit->action);
        $this->assertStringNotContainsString($user->password, $resetAudit->action);

        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
        ]))
            ->assertOk()
            ->assertSee('Tautan Reset Tidak Valid atau Kedaluwarsa');

        $this->post(route('password.update'), [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
            'password' => 'sandiLain9',
            'password_confirmation' => 'sandiLain9',
        ])->assertStatus(403);
    }

    public function test_reset_password_link_expires_after_30_minutes_even_when_unused(): void
    {
        $this->freezeTime();

        $user = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewilestari@gmail.com',
            'phone' => '6281234500005',
            'password' => Hash::make('AwalPass1'),
            'role' => 'user',
        ]);

        $tokenService = app(PasswordResetTokenService::class);
        $expires = $tokenService->generateExpiresTimestamp();
        $token = $tokenService->generate($user, $expires);

        $this->travel(29)->minutes();

        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
        ]))
            ->assertOk()
            ->assertSee('Buat Kata Sandi Baru');

        $this->travel(2)->minutes(); // Total 31 minutes elapsed

        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
        ]))
            ->assertOk()
            ->assertSee('Tautan Reset Tidak Valid atau Kedaluwarsa');

        $this->post(route('password.update'), [
            'email' => $user->email,
            'expires' => $expires,
            'token' => $token,
            'password' => 'sandiBaru9',
            'password_confirmation' => 'sandiBaru9',
        ])->assertStatus(403);

        $user->refresh();
        $this->assertTrue(Hash::check('AwalPass1', $user->password));
    }

    public function test_profile_password_update_requires_current_password_logs_audit_and_invalidates_reset_token(): void
    {
        $user = User::create([
            'name' => 'Siti Aminah',
            'email' => 'sitiaminah@gmail.com',
            'phone' => '6281234500004',
            'password' => Hash::make('PassLama1'),
            'role' => 'user',
        ]);

        $tokenService = app(PasswordResetTokenService::class);
        $oldExpires = $tokenService->generateExpiresTimestamp();
        $oldToken = $tokenService->generate($user, $oldExpires);

        $this->actingAs($user)
            ->post(route('profile.password.update'), [
                'current_password' => 'SalahPass1',
                'password' => 'PassBaru2',
                'password_confirmation' => 'PassBaru2',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->post(route('profile.password.update'), [
                'current_password' => 'PassLama1',
                'password' => 'PassLama1',
                'password_confirmation' => 'PassLama1',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($user)
            ->post(route('profile.password.update'), [
                'current_password' => 'PassLama1',
                'password' => 'baruSandi9',
                'password_confirmation' => 'baruSandi9',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('baruSandi9', $user->password));

        $audit = AuditLog::latest('id')->first();
        $this->assertNotNull($audit);
        $this->assertSame($user->id, $audit->user_id);
        $this->assertSame(User::class, $audit->auditable_type);
        $this->assertSame($user->id, $audit->auditable_id);
        $this->assertStringContainsString('Mengubah kata sandi akun', $audit->action);
        $this->assertNull($audit->old_values);
        $this->assertNull($audit->new_values);
        $this->assertStringNotContainsString('baruSandi9', $audit->action);
        $this->assertStringNotContainsString($user->password, $audit->action);

        $this->get(route('password.reset.form', [
            'email' => $user->email,
            'expires' => $oldExpires,
            'token' => $oldToken,
        ]))
            ->assertOk()
            ->assertSee('Tautan Reset Tidak Valid atau Kedaluwarsa');
    }
}
