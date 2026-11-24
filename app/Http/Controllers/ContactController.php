<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function submit(Request $request): JsonResponse
    {
        // Honeypot : champ caché, rempli seulement par les robots. On répond OK sans rien envoyer.
        if ($request->filled('website')) {
            return response()->json(null, 200);
        }

        $request->validate([
            'company' => 'required|string',
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'gender' => 'required|string',
            'email' => 'required|email',
            'mobilePhone' => 'required|string',
            'agences' => 'required|string',
            'service' => 'string',
            'affirmation' => 'string',
            'subject' => 'string',
            'message' => 'required|string',
            // Seul un nom renvoyé par fileStore est accepté : empêche de joindre un fichier du serveur (../../.env).
            'filename' => ['nullable', 'regex:/^[A-Za-z0-9]{40}(\.[a-z0-9]{2,4})?$/'],
        ]);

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
                $message->from('noreply@groupe-demo.example');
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

                if ((config('groupemo.agences.villenord') === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc(config('groupemo.mails.commerce_grenoble'), 'Service commercial '.config('groupemo.agences.villenord'));
                }
                elseif ((config('groupemo.agences.villenord') === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc(config('groupemo.mails.sav_grenoble'), 'Service SAV '.config('groupemo.agences.villenord'));
                }
                elseif ((config('groupemo.agences.villenord') === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc(config('groupemo.mails.administratif_grenoble'), 'Service administratif '.config('groupemo.agences.villenord'));
                }
                elseif ((config('groupemo.agences.villenord') === $request->agences) && ($request->service === 'Recrutement')) {
                    $message->bcc(config('groupemo.mails.rh'), 'Service recrutement '.config('groupemo.agences.villenord'));
                }
                elseif ((config('groupemo.agences.montsud') === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc(config('groupemo.mails.commerce_chambery'), 'Service commercial '.config('groupemo.agences.montsud'));
                }
                elseif ((config('groupemo.agences.montsud') === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc(config('groupemo.mails.sav_chambery'), 'Service SAV '.config('groupemo.agences.montsud'));
                }
                elseif ((config('groupemo.agences.montsud') === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc(config('groupemo.mails.administratif_chambery'), 'Service administratif '.config('groupemo.agences.montsud'));
                }
                elseif ((config('groupemo.agences.montsud') === $request->agences) && ($request->service === 'Recrutement')) {
                    $message->bcc(config('groupemo.mails.rh'), 'Service recrutement '.config('groupemo.agences.montsud'));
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

        // Texte fixe, sans rien de saisi : le formulaire ne peut plus servir à envoyer un message choisi à un tiers.
        Mail::raw(
            "Bonjour,\n\nNous avons bien reçu votre message et nous vous répondrons dans les meilleurs délais.\n\nGroupe Démo\nhttps://www.groupe-demo.example",
            function ($message) use ($request) {
                $message->from('noreply@groupe-demo.example');
                $message->to($request->email);
                $message->subject('Groupe Démo : message bien reçu');
            }
        );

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
        $newContactSave-> save();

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
