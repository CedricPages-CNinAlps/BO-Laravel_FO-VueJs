<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/** S10 (Refonte-BO, B7) : double authentification par application (Google ou Microsoft Authenticator…). */
class DeuxFacteursController extends Controller
{
    /** Code demandé après le mot de passe. */
    public function demander()
    {
        if (! Auth::user()->totp_active_le) {
            return redirect()->route('deux-facteurs-activer');
        }

        return view('auth.deux-facteurs');
    }

    public function verifier(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->totp_active_le !== null, 404);
        $this->controler($request, $user->totp_secret, 'code');
        $request->session()->put('deux_facteurs_ok', $user->id);

        return redirect()->intended(route('dashboard'));
    }

    /** Activation : nouvelle clé gardée en session jusqu'à la saisie d'un premier code juste. */
    public function activer(Request $request)
    {
        $user = Auth::user();
        if ($user->totp_active_le) {
            return view('auth.deux-facteurs-activer', ['active' => true, 'obligatoire' => $this->obligatoire()]);
        }
        $secret = $request->session()->get('totp_en_attente') ?? tap(Totp::secret(), fn ($s) => $request->session()->put('totp_en_attente', $s));

        return view('auth.deux-facteurs-activer', [
            'active' => false,
            'secret' => trim(chunk_split($secret, 4, ' ')),
            'lien' => Totp::lien($secret, $user->email),
            'obligatoire' => $this->obligatoire(),
        ]);
    }

    public function confirmer(Request $request)
    {
        $user = Auth::user();
        $secret = $request->session()->get('totp_en_attente');
        abort_if($secret === null || $user->totp_active_le, 404);
        $this->controler($request, $secret, 'code');

        $user->forceFill(['totp_secret' => $secret, 'totp_active_le' => now()])->save();
        $request->session()->forget('totp_en_attente');
        $request->session()->put('deux_facteurs_ok', $user->id);

        return redirect()->intended(route('dashboard'))->with('success', 'Double authentification activée : un code vous sera demandé à chaque connexion.');
    }

    /** Désactivation par l'utilisateur lui-même, sur un code juste (preuve qu'il a le téléphone), sauf si elle est imposée. */
    public function desactiver(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->totp_active_le && ! $this->obligatoire(), 404);
        $this->controler($request, $user->totp_secret, 'code');
        $user->forceFill(['totp_secret' => null, 'totp_active_le' => null])->save();

        return redirect()->route('dashboard')->with('success', 'Double authentification désactivée.');
    }

    private function obligatoire(): bool
    {
        return Auth::user()->doitAvoirDeuxFacteurs() && config('groupemo.deux_facteurs_obligatoire');
    }

    /** 5 essais par minute ; un code déjà utilisé est refusé (il resterait valable 30 s pour qui l'aurait vu). */
    private function controler(Request $request, string $secret, string $champ): void
    {
        $request->validate([$champ => 'required|string|max:10']);
        $cle = 'deux-facteurs:' . Auth::id();
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            throw ValidationException::withMessages([$champ => 'Trop d\'essais. Réessayez dans ' . RateLimiter::availableIn($cle) . ' secondes.']);
        }
        $pas = Totp::verifier($secret, $request->input($champ));
        if ($pas === null || ! Cache::add('totp-utilise:' . Auth::id() . ':' . $pas, true, 90)) {
            RateLimiter::hit($cle, 60);
            throw ValidationException::withMessages([$champ => 'Code incorrect ou déjà utilisé.']);
        }
        RateLimiter::clear($cle);
    }
}
