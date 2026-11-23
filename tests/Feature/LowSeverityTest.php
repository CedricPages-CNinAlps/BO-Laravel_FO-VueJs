<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class LowSeverityTest extends TestCase
{
    public function test_changer_de_mot_de_passe_sans_session_redirige_vers_la_connexion()
    {
        $this->post('/changePassword', ['current-password' => 'x', 'new-password' => 'y'])
            ->assertRedirect('/login');
    }

    public function test_une_piece_jointe_ne_peut_viser_qu_un_modele_autorise()
    {
        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']))
            ->postJson('/bo-groupe-mo/activity/attachments', [
                'attachable_type' => User::class,
                'attachable_id'   => 1,
                'image'           => UploadedFile::fake()->image('a.png'),
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('attachable_type');
    }
}
