<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }

    public function test_password_reset_email_is_in_spanish(): void
    {
        Notification::fake();

        app()->setLocale('es');

        $user = User::factory()->create();

        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo(
            $user,
            ResetPassword::class,
            function (ResetPassword $notification) use ($user) {
                $mail = $notification->toMail($user);

                $this->assertSame(
                    'Restablecé tu contraseña',
                    $mail->subject
                );

                $this->assertSame(
                    'Restablecer contraseña',
                    $mail->actionText
                );

                return true;
            }
        );
    }

    /** RN-13: la respuesta es la misma exista o no el correo. */
    public function test_requesting_a_link_does_not_reveal_if_the_email_is_registered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        // La segunda vez con el mismo correo registrado entra en el límite de
        // un envío por minuto: tampoco tiene que notarse.
        foreach ([$user->email, $user->email, 'nadie@example.com'] as $email) {
            $this->from('/forgot-password')
                ->post('/forgot-password', ['email' => $email])
                ->assertRedirect('/forgot-password')
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', __('passwords.sent'));
        }

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    /** RN-13: con un enlace inválido tampoco se distingue si el correo existe. */
    public function test_resetting_with_a_bad_token_does_not_reveal_if_the_email_is_registered(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'nadie@example.com'] as $email) {
            $this->post('/reset-password', [
                'token' => 'token-inventado',
                'email' => $email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertSessionHasErrors(['email' => __('passwords.token')]);
        }
    }
}
