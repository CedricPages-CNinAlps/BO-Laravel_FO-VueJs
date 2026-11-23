<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContactSubmitTest extends TestCase
{
    // Chaque test crée seulement les tables dont il a besoin (SQLite en mémoire, vidée entre deux tests).

    protected function setUp(): void
    {
        parent::setUp();
        // En local et en preprod, tout le site est derrière une connexion (en prod, /submit est public).
        $this->actingAs((new User())->forceFill(['role' => 'superAdmin']));
        // Mail::fake() ignore les mails sans Mailable (Laravel 8) : on lit les vrais messages construits.
        config(['mail.default' => 'array']);
        Schema::create('contact_saves', function ($table) {
            $table->id();
            foreach (['company', 'gender', 'firstname', 'lastname', 'email', 'mobilePhone', 'agences',
                         'service', 'affirmation', 'subject', 'message', 'filename'] as $column) {
                $table->text($column)->nullable();
            }
            $table->timestamps();
        });
    }

    private function fields(array $extra = []): array
    {
        return array_merge([
            'company' => 'Test', 'firstname' => 'A', 'lastname' => 'B', 'gender' => 'M',
            'email' => 'tiers@example.com', 'mobilePhone' => '0600000000', 'agences' => 'Service Web',
            'subject' => 'Gagnez un iPhone', 'message' => 'SPAM http://arnaque.example',
        ], $extra);
    }

    /** @return \Swift_Message[] */
    private function sentMessages(): array
    {
        return app('mailer')->getSwiftMailer()->getTransport()->messages()->all();
    }

    public function test_le_visiteur_ne_recoit_qu_un_accuse_au_texte_fixe()
    {
        $this->postJson('/submit', $this->fields())->assertOk();

        $toVisitor = array_values(array_filter($this->sentMessages(), fn ($m) => array_key_exists('tiers@example.com', (array) $m->getTo())));
        $this->assertCount(1, $toVisitor);
        $this->assertStringNotContainsString('arnaque', $toVisitor[0]->getBody());
        $this->assertStringNotContainsString('iPhone', $toVisitor[0]->getSubject());

        // Le mail complet part en interne, sans le visiteur en destinataire.
        $internal = array_values(array_filter($this->sentMessages(), fn ($m) => str_contains($m->getBody(), 'arnaque')));
        $this->assertCount(1, $internal);
        $this->assertArrayNotHasKey('tiers@example.com', $internal[0]->getTo() + (array) $internal[0]->getCc() + (array) $internal[0]->getBcc());
        $this->assertArrayHasKey('tiers@example.com', $internal[0]->getReplyTo());
    }

    public function test_le_honeypot_rempli_n_envoie_rien()
    {
        $this->postJson('/submit', $this->fields(['website' => 'http://bot.example']))->assertOk();

        $this->assertEmpty($this->sentMessages());
    }

    public function test_au_dela_de_5_envois_en_10_minutes_c_est_refuse()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/submit', $this->fields())->assertOk();
        }

        $this->postJson('/submit', $this->fields())->assertStatus(429);
    }

    public function test_le_html_du_visiteur_est_echappe_dans_le_mail_interne()
    {
        $this->postJson('/submit', $this->fields(['message' => '<a href="http://phishing.example">Cliquez</a>']))->assertOk();

        $internal = array_values(array_filter($this->sentMessages(), fn ($m) => str_contains($m->getBody(), 'phishing')));
        $this->assertCount(1, $internal);
        $this->assertStringContainsString('&lt;a href=', $internal[0]->getBody());
        $this->assertStringNotContainsString('<a href="http://phishing', $internal[0]->getBody());
    }
}
