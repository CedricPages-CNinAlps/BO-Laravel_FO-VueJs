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
        // On lit les vrais messages construits (Mail::fake() ne voit pas les mails envoyés sans Mailable).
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
            'subject' => 'Gagnez un iPhone', 'message' => 'SPAM http://arnaque.example', 'debut' => encrypt(now()->subMinute()->timestamp),
        ], $extra);
    }

    // Mails envoyés (transport array de Symfony Mailer), adresses en clés : ['to' => ['x@y' => true], 'subject' => …, 'body' => …].
    private function sentMessages(): array
    {
        $emails = fn (array $addresses) => array_fill_keys(array_map(fn ($a) => $a->getAddress(), $addresses), true);

        return app('mailer')->getSymfonyTransport()->messages()->map(function ($sent) use ($emails) {
            $m = $sent->getOriginalMessage();

            return ['to' => $emails($m->getTo()), 'cc' => $emails($m->getCc()), 'bcc' => $emails($m->getBcc()),
                'replyTo' => $emails($m->getReplyTo()), 'subject' => $m->getSubject(), 'body' => (string) ($m->getHtmlBody() ?? $m->getTextBody())];
        })->all();
    }

    public function test_le_visiteur_ne_recoit_qu_un_accuse_au_texte_fixe()
    {
        $this->postJson('/submit', $this->fields())->assertOk();

        $toVisitor = array_values(array_filter($this->sentMessages(), fn ($m) => array_key_exists('tiers@example.com', $m['to'])));
        $this->assertCount(1, $toVisitor);
        $this->assertStringNotContainsString('arnaque', $toVisitor[0]['body']);
        $this->assertStringNotContainsString('iPhone', $toVisitor[0]['subject']);

        // Le mail complet part en interne, sans le visiteur en destinataire.
        $internal = array_values(array_filter($this->sentMessages(), fn ($m) => str_contains($m['body'], 'arnaque')));
        $this->assertCount(1, $internal);
        $this->assertArrayNotHasKey('tiers@example.com', $internal[0]['to'] + $internal[0]['cc'] + $internal[0]['bcc']);
        $this->assertArrayHasKey('tiers@example.com', $internal[0]['replyTo']);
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

        $internal = array_values(array_filter($this->sentMessages(), fn ($m) => str_contains($m['body'], 'phishing')));
        $this->assertCount(1, $internal);
        $this->assertStringContainsString('&lt;a href=', $internal[0]['body']);
        $this->assertStringNotContainsString('<a href="http://phishing', $internal[0]['body']);
    }

    // N11 : /submit archive seul le contact (une ligne) ; l'ancien appel « save-form » n'existe plus.
    public function test_submit_archive_le_contact_et_save_form_n_existe_plus()
    {
        $this->post('/submit', $this->fields())->assertOk();
        $this->assertSame(1, \App\Models\ContactSave::count());

        $this->assertNotSame(200, $this->post('/bo-groupe-mo/contactsaved/save-form', $this->fields())->status());
    }

    // F1 : serveur de mail en panne → le message est quand même archivé, l'erreur est notée au journal.
    public function test_une_panne_du_serveur_de_mail_ne_perd_pas_le_message()
    {
        $panne = new \Symfony\Component\Mailer\Exception\TransportException('Connexion SMTP impossible');
        \Illuminate\Support\Facades\Mail::shouldReceive('send')->once()->andThrow($panne);
        \Illuminate\Support\Facades\Mail::shouldReceive('raw')->once()->andThrow($panne);
        \Illuminate\Support\Facades\Log::shouldReceive('error')->twice();

        $this->postJson('/submit', $this->fields())->assertOk();
        $this->assertSame('SPAM http://arnaque.example', \App\Models\ContactSave::sole()->message);
    }
}
