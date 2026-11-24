<?php

namespace Tests\Feature;

use Illuminate\Support\Env;
use Tests\TestCase;

// N6 : le cookie de session est Secure dès que le site est en https, même avec SESSION_SECURE_COOKIE=false (cas de la prod).
class SessionCookieTest extends TestCase
{
    private array $saved = [];

    /** Relance l'application avec des variables d'environnement données (la config est lue au démarrage). */
    private function bootWith(array $vars): void
    {
        foreach ($vars as $k => $v) {
            $this->saved[$k] ??= $_SERVER[$k] ?? null;
            $_SERVER[$k] = $_ENV[$k] = $v;
            putenv("$k=$v");
        }
        $this->forgetDotenv();
        $this->refreshApplication();
    }

    // Le lecteur du .env réécrit au redémarrage les variables qu'il a lui-même chargées : on le recrée pour qu'il garde les nôtres.
    private function forgetDotenv(): void
    {
        (new \ReflectionProperty(Env::class, 'repository'))->setValue(null, null);
    }

    protected function tearDown(): void
    {
        foreach ($this->saved as $k => $v) {
            if ($v === null) {
                unset($_SERVER[$k], $_ENV[$k]);
                putenv($k);
            } else {
                $_SERVER[$k] = $_ENV[$k] = $v;
                putenv("$k=$v");
            }
        }
        $this->forgetDotenv();
        parent::tearDown();
    }

    public function test_site_en_https_cookie_secure_malgre_le_env()
    {
        $this->bootWith(['APP_URL' => 'https://www.groupe-demo.example', 'SESSION_SECURE_COOKIE' => 'false']);
        $this->assertTrue(config('session.secure'));

        $cookie = collect($this->get('/login')->headers->getCookies())->first(fn ($c) => $c->getName() === config('session.cookie'));
        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isSecure());
    }

    public function test_local_en_http_suit_le_env()
    {
        $this->bootWith(['APP_URL' => 'http://localhost:8888', 'SESSION_SECURE_COOKIE' => 'false']);
        $this->assertFalse(config('session.secure'));

        $this->bootWith(['SESSION_SECURE_COOKIE' => 'true']);
        $this->assertTrue(config('session.secure'));
    }
}
