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
//            'name' => 'required|string',
            'gender' => 'required|string',
            'email' => 'required|email',
            'mobilePhone' => 'required|string',
            'agences' => 'required|string',
            'subject' => 'required|string',
            'message' => 'required',
        ]);

        Mail::send('templatesMails.contact', array(
            'company' => $request['company'],
            'firstname' => $request['firstname'],
            'lastname' => $request['lastname'],
//            'name' => $request['name'],
            'gender' => $request['gender'],
            'email' => $request['email'],
            'mobilePhone' => $request['mobilePhone'],
            'agences' => $request['agences'],
            'subject' => $request['subject'],
            'form_message' => $request['message'],
        ), function($message) use ($request){
            $message->from($request->email);
//            $message->to($request->email)->cc('magasin@cmo38.fr', 'CMO')->subject("request->subject");

            if ($request->agences == "Agence CMO"){
                $message->to($request->email)
                    ->bcc('magasin@cmo38.fr', 'CMO')
                    ->subject($request->subject);
            }

            elseif ($request->agences == "Agence DMO") {
                $message->to($request->email)
                    ->bcc('magasin@dmo73.fr', 'DMO')
                    ->subject($request->subject);
            }

            elseif ($request->agences == "Agence EMO"){
                $message->to($request->email)
                    ->bcc('magasin@emo38.fr', 'EMO')
                    ->subject($request->subject);
            }

            else {
                $message->to($request->email)
                    ->bcc('web.groupe.mo@gmail.com', 'Service Web')
                    ->subject($request->subject);
            }
        });

        return response()->json(null, '200');
    }
}
