<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(function (object $notifiable, string $token): MailMessage {
            $url = route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);
            $minutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

            return (new MailMessage)
                ->subject('Restablece tu contraseña de Lukia')
                ->greeting('Hola, '.$notifiable->name)
                ->line('Recibimos una solicitud para cambiar la contraseña de tu cuenta.')
                ->action('Crear nueva contraseña', $url)
                ->line("El enlace vence en {$minutes} minutos.")
                ->line('Si no solicitaste el cambio, ignora este mensaje: tu contraseña actual sigue funcionando.')
                ->salutation('El equipo de Lukia');
        });
    }
}
