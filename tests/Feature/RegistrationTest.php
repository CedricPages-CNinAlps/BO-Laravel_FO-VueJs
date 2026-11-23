<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * L'inscription publique de Breeze est volontairement fermée (routes commentées dans routes/auth.php) :
 * les comptes sont créés par un administrateur depuis le BO. Ces tests protègent ce choix.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_aucune_route_d_inscription_publique()
    {
        $this->assertFalse(Route::has('register'));
    }

    public function test_impossible_de_se_creer_un_compte_sans_passer_par_le_bo()
    {
        $this->post('/register', [
            'name'                  => 'Test User',
            'email'                 => 'test@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }
}
