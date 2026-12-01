<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_password_recovery(): void
    {
        $this->get('/login')->assertOk()->assertSee('¿Olvidaste tu contraseña?');
        $this->get('/recuperar')->assertOk()->assertSee('Recupera tu contraseña');
    }

    public function test_user_receives_a_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'ana@example.com']);
        $this->from('/recuperar')->post('/recuperar', ['email' => 'ana@example.com'])->assertRedirect('/recuperar')->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);
            $this->assertSame('Restablece tu contraseña de Lukia', $mail->subject);
            $this->assertStringContainsString('/restablecer/'.$notification->token, $mail->actionUrl);
            return true;
        });
    }

    public function test_unknown_email_gets_the_same_response_without_sending_anything(): void
    {
        Notification::fake();
        $this->from('/recuperar')->post('/recuperar', ['email' => 'nadie@example.com'])->assertRedirect('/recuperar')->assertSessionHas('status')->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }

    public function test_user_can_set_a_new_password_with_a_valid_token(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'ana@example.com']);
        $this->post('/recuperar', ['email' => 'ana@example.com']);
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) { $token = $notification->token; return true; });
        $this->get('/restablecer/'.$token.'?email=ana@example.com')->assertOk()->assertSee('Crea una contraseña nueva')->assertSee('ana@example.com');
        $this->post('/restablecer', ['token' => $token, 'email' => 'ana@example.com', 'password' => 'nueva-clave-segura', 'password_confirmation' => 'nueva-clave-segura'])->assertRedirect('/login')->assertSessionHas('status');
        $this->assertTrue(Hash::check('nueva-clave-segura', $user->fresh()->password));
        $this->post('/login', ['email' => 'ana@example.com', 'password' => 'nueva-clave-segura'])->assertRedirect('/panel');
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'ana@example.com']);
        $original = $user->password;
        $this->from('/restablecer/falso')->post('/restablecer', ['token' => 'falso', 'email' => 'ana@example.com', 'password' => 'nueva-clave-segura', 'password_confirmation' => 'nueva-clave-segura'])->assertRedirect('/restablecer/falso')->assertSessionHasErrors('email');
        $this->assertSame($original, $user->fresh()->password);
    }
}
