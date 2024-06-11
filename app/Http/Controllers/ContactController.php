<?php

namespace App\Http\Controllers;

use App\Models\ContactSave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function submit(Request $request): JsonResponse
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
            'filename' => 'string',
        ]);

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
        $newContactSave-> save();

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
                $message->to($request->email);
                $message->bcc(env('VAR_MAIL_WEB'), env('VAR_GLOB_WEB'));
                if ($request->filename != null) {
                    $message->attach('uploads/filereceived/'.$request->filename);
                }

                if ($request->affirmation != null) {
                    $message->subject($request->affirmation . ' ' . $request->subject);
                } else {
                    $message->subject($request->subject);
                }

                if ((env('VAR_GLOB_GRENOBLE') === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc(env('VAR_MAIL_COMMERCE_GRENOBLE'), 'Service commercial '.env('VAR_GLOB_GRENOBLE'));
                }
                elseif ((env('VAR_GLOB_GRENOBLE') === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc(env('VAR_MAIL_SAV_GRENOBLE'), 'Service SAV '.env('VAR_GLOB_GRENOBLE'));
                }
                elseif ((env('VAR_GLOB_GRENOBLE') === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc(env('VAR_MAIL_ADMINISTRATIF_GRENOBLE'), 'Service administratif '.env('VAR_GLOB_GRENOBLE'));
                }
                elseif ((env('VAR_GLOB_GRENOBLE') === $request->agences) && ($request->service === 'Recrutement')) {
                    $message->bcc(env('VAR_MAIL_RH'), 'Service recrutement '.env('VAR_GLOB_GRENOBLE'));
                }
                elseif ((env('VAR_GLOB_CHAMBERY') === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc(env('VAR_MAIL_COMMERCE_CHAMBERY'), 'Service commercial '.env('VAR_GLOB_CHAMBERY'));
                }
                elseif ((env('VAR_GLOB_CHAMBERY') === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc(env('VAR_MAIL_SAV_CHAMBERY'), 'Service SAV '.env('VAR_GLOB_CHAMBERY'));
                }
                elseif ((env('VAR_GLOB_CHAMBERY') === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc(env('VAR_MAIL_ADMINISTRATIF_CHAMBERY'), 'Service administratif '.env('VAR_GLOB_CHAMBERY'));
                }
                elseif ((env('VAR_GLOB_CHAMBERY') === $request->agences) && ($request->service === 'Recrutement')) {
                    $message->bcc(env('VAR_MAIL_RH'), 'Service recrutement '.env('VAR_GLOB_CHAMBERY'));
                }
                elseif ((env('VAR_GLOB_NORD_ISERE') === $request->agences) && ($request->service === 'Commercial')) {
                    $message->bcc(env('VAR_MAIL_COMMERCE_NORD_ISERE'), 'Service commercial '.env('VAR_GLOB_NORD_ISERE'));
                }
                elseif ((env('VAR_GLOB_NORD_ISERE') === $request->agences) && ($request->service === 'SAV')) {
                    $message->bcc(env('VAR_MAIL_SAV_GRENOBLE'), 'Service SAV '.env('VAR_GLOB_NORD_ISERE'));
                }
                elseif ((env('VAR_GLOB_NORD_ISERE') === $request->agences) && ($request->service === 'Administration')) {
                    $message->bcc(env('VAR_MAIL_ADMINISTRATIF_NORD_ISERE'), 'Service administratif '.env('VAR_GLOB_NORD_ISERE'));
                }
                elseif ((env('VAR_GLOB_NORD_ISERE') === $request->agences) && ($request->service === 'Recrutement')) {
                    $message->bcc(env('VAR_MAIL_RH'), 'Service recrutement '.env('VAR_GLOB_NORD_ISERE'));
                }
                else {
                    $message->bcc(env('VAR_MAIL_WEB'), env('VAR_GLOB_WEB'));
                }

            });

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
            $newContactSave->filename = env('APP_URL') . '/uploads/filereceived/' . $request->input('filename');
        }
        $newContactSave-> save();

        return response()->json(null,'200');
    }

    public function fileStore(Request $request): JsonResponse
    {

            $upload_path = public_path('uploads/filereceived/');
            $file_name = $request->file->getClientOriginalName();
            $request->file->move($upload_path, $file_name);

        return response()->json(['successUpload' => 'Vous avez téléchargé avec succès " ' . $file_name . ' "']);
    }
}
