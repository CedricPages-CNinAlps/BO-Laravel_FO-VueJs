<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// N9 : changer son mot de passe suit la même règle que la création de compte (8 caractères au moins).
class ChangePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_six_caracteres_refuses_huit_acceptes()
    {
        $user = User::factory()->create(['password' => Hash::make('ancien-mot-de-passe')]);
        $send = fn (string $new) => $this->actingAs($user)->from('/changePassword')->post('/changePassword', [
            'current-password' => 'ancien-mot-de-passe', 'new-password' => $new, 'new-password_confirmation' => $new,
        ]);

        $send('abc123')->assertSessionHasErrors('new-password');
        $this->assertTrue(Hash::check('ancien-mot-de-passe', $user->fresh()->password));

        $send('abcd1234')->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertTrue(Hash::check('abcd1234', $user->fresh()->password));
    }
}
