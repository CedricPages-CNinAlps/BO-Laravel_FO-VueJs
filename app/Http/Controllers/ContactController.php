<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use App\Support\Purge;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    // S2 : un humain met plus de 3 s à remplir le formulaire ; un robot poste aussitôt la page chargée.
    private const DELAI_MINIMAL = 3;

    public function submit(Request $request): JsonResponse
    {
        // Honeypot : champ caché, rempli seulement par les robots. On répond OK sans rien envoyer.
        if ($request->filled('website')) {
            return response()->json(null, 200);
        }

        // S2 : « debut » = heure de chargement de la page, chiffrée par le serveur (home.blade.php), donc infalsifiable.
        try {
            $debut = (int) decrypt((string) $request->input('debut'));
        } catch (DecryptException) {
            return response()->json(['errors' => ['message' => ['Le formulaire a expiré : rechargez la page puis renvoyez votre message.']]], 422);
        }
        if (now()->timestamp - $debut < self::DELAI_MINIMAL) {
            return response()->json(null, 200); // trop rapide : traité comme le honeypot, sans rien envoyer
        }

        $request->validate([
            // S1 : longueurs bornées (un message de plusieurs Mo partait par mail et en base)
            'company' => 'required|string|max:255',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'gender' => 'required|string|max:50',
            'email' => 'required|email:rfc|max:255',
            'mobilePhone' => 'required|string|max:30',
            'agences' => 'required|string|max:255',
            'service' => 'string|max:255',
            'affirmation' => 'string|max:255',
            'subject' => 'string|max:255',
            'message' => 'required|string|max:5000',
            // Seul un nom renvoyé par fileStore est accepté : empêche de joindre un fichier du serveur (../../.env).
            'filename' => ['nullable', 'regex:/^[A-Za-z0-9]{40}(\.[a-z0-9]{2,4})?$/'],
        ]);

        // F1 : le message est archivé avant tout envoi ; une panne du serveur de mail ne le fait plus perdre
        // (il reste lisible dans le BO, Messages reçus).
        $newContactSave = new ContactSave();
        $newContactSave->company = $request->input('company');
        $newContactSave->gender = $request->input('gender');
        $newContactSave->firstname = $request->input('firstname');
        $newContactSave->lastname = $request->input('lastname');
        $newContactSave->email = $request->input('email');
        $newContactSave->mobilePhone = $request->input('mobilePhone');
        $newContactSave->agences = $request->input('agences');
        $newContactSave->service = $request->input('service');
        $newContactSave->affirmation = $request->input('affirmation');
        $newContactSave->subject = $request->input('subject');
        $newContactSave->message = $request->input('message');
        if ($request->input('filename') !== null) {
            $newContactSave->filename = $request->input('filename');
        }
        $newContactSave->save();

        try {
            Mail::send('templatesMails.contact', [
                'company' => $request['company'],
                'firstname' => $request['firstname'],
                'lastname' => $request['lastname'],
                'gender' => $request['gender'],
                'email' => $request['email'],
                'mobilePhone' => $request['mobilePhone'],
                'agences' => $request['agences'],
                'service' => $request['service'],
                'affirmation' => $request['affirmation'],
                'subject' => $request['subject'],
                'form_message' => $request['message'],
                'filename' => $request['filename'],
            ],

                function ($message) use ($request) {
                    $message->from('noreply@groupe-mo.fr');
                    $message->AddReplyTo($request->email);
                    // Le mail complet ne part plus qu'en interne : le visiteur reçoit un accusé au texte fixe (plus bas).
                    $message->to(config('groupemo.mails.web'), config('groupemo.agences.web'));
                    if ($request->filename != null && Storage::disk('local')->exists('filereceived/'.$request->filename)) {
                        $message->attach(Storage::disk('local')->path('filereceived/'.$request->filename));
                    }

                    if ($request->affirmation != null) {
                        $message->subject($request->affirmation . ' ' . $request->subject);
                    } else {
                        $message->subject($request->subject);
                    }

                    if ((config('groupemo.agences.grenoble') === $request->agences) && ($request->service === 'Commercial')) {
                        $message->bcc(config('groupemo.mails.commerce_grenoble'), 'Service commercial '.config('groupemo.agences.grenoble'));
                    }
                    elseif ((config('groupemo.agences.grenoble') === $request->agences) && ($request->service === 'SAV')) {
                        $message->bcc(config('groupemo.mails.sav_grenoble'), 'Service SAV '.config('groupemo.agences.grenoble'));
                    }
                    elseif ((config('groupemo.agences.grenoble') === $request->agences) && ($request->service === 'Administration')) {
                        $message->bcc(config('groupemo.mails.administratif_grenoble'), 'Service administratif '.config('groupemo.agences.grenoble'));
                    }
                    elseif ((config('groupemo.agences.grenoble') === $request->agences) && ($request->service === 'Recrutement')) {
                        $message->bcc(config('groupemo.mails.rh'), 'Service recrutement '.config('groupemo.agences.grenoble'));
                    }
                    elseif ((config('groupemo.agences.chambery') === $request->agences) && ($request->service === 'Commercial')) {
                        $message->bcc(config('groupemo.mails.commerce_chambery'), 'Service commercial '.config('groupemo.agences.chambery'));
                    }
                    elseif ((config('groupemo.agences.chambery') === $request->agences) && ($request->service === 'SAV')) {
                        $message->bcc(config('groupemo.mails.sav_chambery'), 'Service SAV '.config('groupemo.agences.chambery'));
                    }
                    elseif ((config('groupemo.agences.chambery') === $request->agences) && ($request->service === 'Administration')) {
                        $message->bcc(config('groupemo.mails.administratif_chambery'), 'Service administratif '.config('groupemo.agences.chambery'));
                    }
                    elseif ((config('groupemo.agences.chambery') === $request->agences) && ($request->service === 'Recrutement')) {
                        $message->bcc(config('groupemo.mails.rh'), 'Service recrutement '.config('groupemo.agences.chambery'));
                    }
    //                elseif ((config('groupemo.agences.nord_isere') === $request->agences) && ($request->service === 'Commercial')) {
    //                    $message->bcc(config('groupemo.mails.commerce_nord_isere'), 'Service commercial '.config('groupemo.agences.nord_isere'));
    //                }
    //                elseif ((config('groupemo.agences.nord_isere') === $request->agences) && ($request->service === 'SAV')) {
    //                    $message->bcc(config('groupemo.mails.sav_grenoble'), 'Service SAV '.config('groupemo.agences.nord_isere'));
    //                }
    //                elseif ((config('groupemo.agences.nord_isere') === $request->agences) && ($request->service === 'Administration')) {
    //                    $message->bcc(config('groupemo.mails.administratif_nord_isere'), 'Service administratif '.config('groupemo.agences.nord_isere'));
    //                }
    //                elseif ((config('groupemo.agences.nord_isere') === $request->agences) && ($request->service === 'Recrutement')) {
    //                    $message->bcc(config('groupemo.mails.rh'), 'Service recrutement '.config('groupemo.agences.nord_isere'));
    //                }

                });
        } catch (\Throwable $e) {
            report($e); // noté dans le journal ; le message est déjà archivé
        }

        // Texte fixe, sans rien de saisi : le formulaire ne peut plus servir à envoyer un message choisi à un tiers.
        // S2 : au plus 3 accusés par jour vers une même adresse (la limite par IP ne protège pas un tiers visé
        // depuis plusieurs IP). Au-delà, le message est bien transmis, seul l'accusé n'est pas envoyé.
        $cleAccuse = 'accuse:' . sha1(strtolower($request->email));
        if (! RateLimiter::tooManyAttempts($cleAccuse, 3)) {
            RateLimiter::hit($cleAccuse, 86400);
            try {
                Mail::raw(
                    "Bonjour,\n\nNous avons bien reçu votre message et nous vous répondrons dans les meilleurs délais.\n\nGroupe MO\nhttps://www.groupe-mo.fr",
                    function ($message) use ($request) {
                        $message->from('noreply@groupe-mo.fr');
                        $message->to($request->email);
                        $message->subject('Groupe MO : message bien reçu');
                    }
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        Purge::siNecessaire(); // S3, S4 : au plus une fois par jour, messages trop anciens et fichiers orphelins

        return response()->json(null, 200);
    }

    public function fileStore(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:2048',
        ]);

        // Hors de public/ et sous un nom aléatoire : jamais exécutable, ni accessible par URL.
        $stored = $request->file('file')->store('filereceived', 'local');

        return response()->json([
            'successUpload' => 'Vous avez téléchargé avec succès " ' . $request->file('file')->getClientOriginalName() . ' "',
            'filename' => basename($stored),
        ]);
    }
}
