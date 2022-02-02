<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): \Illuminate\Http\JsonResponse
    {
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
        ],

            function ($message) use ($request) {
                $message->from('noreply@groupe-mo.fr');
                $message->AddReplyTo($request->email);
                $message->to($request->email);

                if ($request->affirmation != null) {
                    $message->subject($request->affirmation . ' ' . $request->subject);
                } else {
                    $message->subject($request->subject);
                }

                if (('Agence CMO - Grenoble' === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc('magasin@cmo38.fr', 'Service commercial CMO');
                }
                elseif (('Agence CMO - Grenoble' === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc('sav@cmo38.fr', 'Service SAV CMO');
                }
                elseif (('Agence CMO - Grenoble' === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc('client@groupe-mo.fr', 'Service administratif CMO');
                }
                elseif (('Agence DMO - Chambéry' === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc('magasin@dmo73.fr', 'Service commercial DMO');
                }
                elseif (('Agence DMO - Chambéry' === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc('sav@dmo73.fr', 'Service SAV DMO');
                }
                elseif (('Agence DMO - Chambéry' === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc('client@groupe-mo.fr', 'Service administratif DMO');
                }
                elseif (('Agence EMO - Nord Isère' === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc('magasin@emo38.fr', 'Service commercial EMO');
                }
                elseif (('Agence EMO - Nord Isère' === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc('sav@cmo38.fr', 'Service SAV EMO');
                }
                elseif (('Agence EMO - Nord Isère' === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc('client@groupe-mo.fr', 'Service administratif EMO');
                }
                else {
                    $message->bcc('web@groupe-mo.fr', 'Service Web');
                }

            });

        return response()->json(null, '200');
    }
}
