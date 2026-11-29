<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BackOfficeRoleTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    private function user(string $roleKey): User
    {
        return User::forceCreate([
            'name' => $roleKey, 'email' => uniqid($roleKey) . '@example.com', 'password' => 'x',
            'role' => config('groupemo.roles.' . $roleKey),
        ]);
    }

    public function test_chaque_route_du_bo_figure_dans_la_matrice()
    {
        foreach (Route::getRoutes() as $route) {
            $segments = explode('/', $route->uri());
            if ($segments[0] === 'bo-groupe-mo') {
                $this->assertArrayHasKey($segments[1] ?? '', config('groupemo.permissions'), $route->uri());
            }
        }
    }

    #[DataProvider('refusals')]
    public function test_acces_refuses(string $role, string $method, string $uri)
    {
        $this->actingAs($this->user($role))->call($method, '/bo-groupe-mo/' . $uri)->assertForbidden();
    }

    public static function refusals(): array
    {
        return [
            'lecteur se nomme admin'        => ['reader', 'PUT', 'user/manage-update/1'],
            'lecteur supprime un compte'    => ['reader', 'DELETE', 'user/delete/1'],
            'lecteur modifie une marque'    => ['reader', 'PUT', 'brand/update/1'],
            'lecteur ouvre un formulaire'   => ['reader', 'GET', 'brand/add'],
            'éditeur supprime une marque'   => ['editor', 'DELETE', 'brand/delete/1'],
            'éditeur ouvre le header'       => ['editor', 'GET', 'header/manage'],
            'commerce modifie un produit'   => ['commerce', 'PUT', 'product/update/1'],
            'commerce supprime un contact'  => ['commerce', 'DELETE', 'contactsaved/delete/1'],
            'rh ouvre services contacts'    => ['rh', 'GET', 'servicescontacts/manage'],
            'rh modifie une marque'         => ['rh', 'PUT', 'brand/update/1'],
            'éditeur liste les comptes'     => ['editor', 'GET', 'user/manage'],
            'lecteur envoie une image'      => ['reader', 'POST', 'attachments'],
        ];
    }

    public function test_un_compte_ne_modifie_que_ses_propres_informations()
    {
        $reader = $this->user('reader');
        $other = $this->user('editor');

        // S6 : sans mot de passe confirmé récemment, renvoi vers sa confirmation (une session volée ne suffit pas)
        $this->actingAs($reader)
            ->put('/bo-groupe-mo/user/update-my-information/' . $reader->id, ['name' => 'Moi', 'email' => $reader->email])
            ->assertRedirect(route('password.confirm'));
        $this->assertSame('reader', $reader->fresh()->name);

        $this->withSession(['auth.password_confirmed_at' => time()]);
        $this->actingAs($reader)
            ->put('/bo-groupe-mo/user/update-my-information/' . $other->id, ['name' => 'pirate', 'email' => 'pirate@example.com'])
            ->assertForbidden();
        $this->assertSame('editor', $other->fresh()->name);

        $this->actingAs($reader)
            ->put('/bo-groupe-mo/user/update-my-information/' . $reader->id, ['name' => 'Moi', 'email' => $reader->email])
            ->assertRedirect();
        $this->assertSame('Moi', $reader->fresh()->name);
    }

    public function test_un_admin_ne_touche_ni_aux_super_admins_ni_aux_admins()
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->delete('/bo-groupe-mo/user/delete/' . $this->user('super')->id)->assertForbidden();
        $this->actingAs($admin)->delete('/bo-groupe-mo/user/delete/' . $this->user('admin')->id)->assertForbidden();
    }

    public function test_personne_ne_peut_attribuer_le_role_super_admin()
    {
        $reader = $this->user('reader');

        $this->actingAs($this->user('super'))
            ->put('/bo-groupe-mo/user/manage-update/' . $reader->id, ['role' => config('groupemo.roles.super')])
            ->assertSessionHasErrors('role');
        $this->assertSame(config('groupemo.roles.reader'), $reader->fresh()->role);
    }

    public function test_un_super_admin_change_le_role_d_un_compte()
    {
        $reader = $this->user('reader');

        $this->actingAs($this->user('super'))
            ->put('/bo-groupe-mo/user/manage-update/' . $reader->id, ['role' => config('groupemo.roles.editor')])
            ->assertRedirect();
        $this->assertSame(config('groupemo.roles.editor'), $reader->fresh()->role);
    }
}
