<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'company'   => 'required|string',
            'firstname' => 'required|string',
            'lastname'  => 'required|string',
            'gender'      => 'required|string',
            'email'       => 'required|email',
            'mobilePhone' => 'required|string',
            'agences'     => 'required|string',
            'service'     => 'string',
            'affirmation'     => 'string',
            'subject'     => 'string',
            'message'     => 'required|string',
        ]);

        Mail::send('templatesMails.contact', [
            'company'   => $request['company'],
            'firstname' => $request['firstname'],
            'lastname'  => $request['lastname'],
            'gender'       => $request['gender'],
            'email'        => $request['email'],
            'mobilePhone'  => $request['mobilePhone'],
            'agences'      => $request['agences'],
            'service'      => $request['service'],
            'affirmation'      => $request['affirmation'],
            'subject'      => $request['subject'],
            'form_message' => $request['message'],
        ], function ($message) use ($request) {
            $message->from('noreply@groupe-mo.fr');
            $message->AddReplyTo($request->email);

            if ('Agence CMO' == $request->agences) {
                $message->to($request->email);
                $message->bcc('magasin@cmo38.fr', 'CMO');
                $message->subject($request->subject);
            } elseif ('Agence DMO' == $request->agences) {
                $message->to($request->email);
                $message->bcc('magasin@dmo73.fr', 'DMO');
                $message->subject($request->subject);
            } elseif ('Agence EMO' == $request->agences) {
                $message->to($request->email);
                $message->bcc('magasin@emo38.fr', 'EMO');
                $message->subject($request->subject);
            } else {
                $message->to($request->email);
                $message->bcc('web.groupe.mo@gmail.com', 'Service Web');
                $message->subject($request->subject);
            }
        });

        return response()->json(null, '200');
    }
}
