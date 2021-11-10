@extends('layouts.emails.default')

<?php
$do_not_response        = true;
$unscribe               = false;
$content_default_ending = true;
?>

@section('content')
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tbody>
        <tr>
            <td align="left" style="text-align:left;font-family:'Open Sans',sans-serif;font-size:40px;mso-line-height-rule:exactly;line-height:44px;color:#000000;color:rgba(0,0,0,.87);padding:0 16px;">
                @if ($account->isApplicant())
                    {{ __('emails.account-validation.applicant.validated.title', ['mail_format_name' => $account->mail_format_name]) }}
                @else
                    {{ __('emails.account-validation.company.validated.title', ['mail_format_name' => $account->mail_format_name]) }}
                @endif
            </td>
        </tr>
        <tr>
            <td height="30" style="font-size:30px;line-height:30px;">&nbsp;</td>
        </tr>
        <tr>
            <td align="left" style="text-align:left;font-family:'Open Sans',sans-serif;font-size:16px;mso-line-height-rule:exactly;line-height:20px;color:#000000;color:rgba(0,0,0,.87);padding:0 16px;">
                @if ($account->isApplicant())
                    {{ __('emails.account-validation.applicant.validated.content') }}
                @else
                    {{ __('emails.account-validation.company.validated.content') }}
                @endif
            </td>
        </tr>
        <tr>
            <td align="center" style="text-align:center;font-family:'Open Sans',sans-serif;font-size:16px;mso-line-height-rule:exactly;line-height:20px;color:#000000;color:rgba(0,0,0,.87);padding:16px;">
                <div>
                <!--[if mso]>
                        <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ url(config('app.url_mail') . route('profil.index', [], false)) }}" style="height:40px;v-text-anchor:middle;width:268px;" arcsize="100%" stroke="f" fillcolor="#e91e63">
                                <w:anchorlock/>
                                <center>
                                <![endif]-->
                    <a href="{{ url(config('app.url_mail') . route('profil.index', [], false)) }}" style="background-color:#e91e63;background-image:-owg-linear-gradient(to right, #e91e63, #f44336);background-image:-webkit-gradient(linear,
                                    left top, right top, from(#e91e63), to(#f44336));background-image:linear-gradient(to right, #e91e63, #f44336);color:#fff;
                                    border-radius:40px;display:inline-block;font-family:'Open Sans',sans-serif;font-size:16px;font-weight:bold;line-height:20px;text-align:center;text-decoration:none;padding:8px 16px;-webkit-text-size-adjust:none;">
                        @if ($account->isApplicant())
                            {{ __('emails.account-validation.applicant.validated.link') }}
                        @else
                            {{ __('emails.account-validation.company.validated.link') }}
                        @endif
                    </a>
                    <!--[if mso]>
                    </center>
                    </v:roundrect>
                    <![endif]-->
                </div>
            </td>
        </tr>
        </tbody>
    </table>
@endsection
