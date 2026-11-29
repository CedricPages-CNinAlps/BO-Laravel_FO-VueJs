<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Refonte-BO (B7) : secours si un super admin perd son téléphone (les autres comptes se réinitialisent dans le BO).
Artisan::command('bo:reinitialiser-deux-facteurs {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (! $user) {
        return $this->error("Aucun compte pour $email.");
    }
    $user->forceFill(['totp_secret' => null, 'totp_active_le' => null])->save();
    $this->info("Double authentification de $email réinitialisée : à réactiver à la prochaine connexion.");
})->purpose('Réinitialise la double authentification d\'un compte du BO');
