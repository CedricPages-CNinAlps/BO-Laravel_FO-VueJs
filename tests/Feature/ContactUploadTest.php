<?php

namespace Tests\Feature;

use App\Models\ContactSave;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ContactUploadTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    protected function setUp(): void
    {
        parent::setUp();
        // En local et en preprod, tout le site est derrière une connexion (en prod, ces routes sont publiques).
        if (! str_contains($this->name(), 'anonymes')) {
            $this->actingAs((new User())->forceFill(['role' => 'superAdmin']));
        }
    }

    private function contactFields(array $extra = []): array
    {
        return array_merge([
            'company' => 'Test', 'firstname' => 'A', 'lastname' => 'B', 'gender' => 'M',
            'email' => 'visiteur@example.com', 'mobilePhone' => '0600000000',
            'agences' => 'Service Web', 'message' => 'Bonjour', 'debut' => encrypt(now()->subMinute()->timestamp),
        ], $extra);
    }

    public function test_un_pdf_est_stocke_hors_public_sous_un_nom_aleatoire()
    {
        Storage::fake('local');

        $response = $this->postJson('/store_file', ['file' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')]);

        $response->assertOk();
        $name = $response->json('filename');
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{40}\.pdf$/', $name);
        Storage::disk('local')->assertExists('filereceived/' . $name);
    }

    public function test_un_fichier_php_est_refuse()
    {
        Storage::fake('local');
        $before = count(Storage::disk('local')->allFiles());

        $this->postJson('/store_file', ['file' => UploadedFile::fake()->create('x.php', 1, 'application/x-php')])
            ->assertStatus(422);

        $this->assertCount($before, Storage::disk('local')->allFiles());
    }

    public function test_un_fichier_trop_gros_est_refuse()
    {
        Storage::fake('local');

        $this->postJson('/store_file', ['file' => UploadedFile::fake()->create('cv.pdf', 3000, 'application/pdf')])
            ->assertStatus(422);
    }

    public function test_submit_refuse_un_chemin_vers_un_fichier_du_serveur()
    {
        Mail::fake();

        $this->postJson('/submit', $this->contactFields(['filename' => '../../.env']))
            ->assertStatus(422);
    }

    public function test_le_bo_sert_le_fichier_joint_et_bloque_les_anonymes()
    {
        Storage::fake('local');
        $name = Str::random(40) . '.pdf';
        Storage::disk('local')->put('filereceived/' . $name, '%PDF-1.4');
        Schema::create('contact_saves', function ($table) {
            $table->id();
            $table->string('filename')->nullable();
            $table->timestamps();
        });
        $contact = ContactSave::forceCreate(['filename' => $name]);

        $this->get('/bo-groupe-mo/contactsaved/file/' . $contact->id)->assertRedirect();

        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']))
            ->get('/bo-groupe-mo/contactsaved/file/' . $contact->id)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
