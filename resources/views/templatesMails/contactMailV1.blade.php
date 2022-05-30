<body
    style="font-family:Gotham, 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color:#f0f2ea; margin:0; padding:0; color:#333333;">

<table width="100%" bgcolor="#f0f2ea" cellpadding="0" cellspacing="0" border="0">
    <tbody>
    <tr>
        <td style="padding:40px 0;">
            <table cellpadding="0" cellspacing="0" width="608" border="0" align="center">
                <tbody>
                <tr>
                    <td>
                        <a href="{{ config('app.url') }}" style="display:block; height:100px; margin:0 auto 30px;" target="_blank">
                            @if( $agences == 'Agence CMO - Grenoble')
                                <img src="{{ config('app.url') }}/assets/logos/CMO.jpg" height="100" alt="Agence CMO"
                                     style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence DMO - Chambéry')
                                <img src="{{ config('app.url') }}/assets/logos/DMO.jpg" height="100" alt="Agence DMO"
                                     style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence EMO - Nord Isère')
                                <img src="{{ config('app.url') }}/assets/logos/EMO.jpg" height="100" alt="Agence EMO"
                                     style="display:block; border:0; margin:0;">

                            @else
                                <img src="{{ config('app.url') }}/assets/logos/Groupe_MO.svg" height="120"
                                     alt="Groupe MO"
                                     style="display:block; border:0; margin:0;">

                            @endif
                        </a>

                        <a href="{{ config('app.url') }}" style="display:block; height:100px; margin:0 auto 30px;" target="_blank">
                            @if( $agences == 'Agence CMO - Grenoble')
                                <img src="{{ config('app.url') }}/images/import/qrcode/20220308155149.png" height="100" alt="QR-Code Agence CMO"
                                     style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence DMO - Chambéry')
                                <img src="{{ config('app.url') }}/images/import/qrcode/20220308155249.png" height="100" alt="QR-Code Agence DMO"
                                     style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence EMO - Nord Isère')
                                <img src="{{ config('app.url') }}/images/import/qrcode/20220308155322.png" height="100" alt="QR-Code Agence EMO"
                                     style="display:block; border:0; margin:0;">

                            @else
                                <img src="{{ config('app.url') }}/images/import/qrcode/20220308155052.png" height="120"
                                     alt="QR-Code Groupe MO"
                                     style="display:block; border:0; margin:0;">
                            @endif
                        </a>

                        <table cellpadding="0" cellspacing="0" border="0" width="100%">
                            <tbody>

                            <tr>

                                <td colspan="3" rowspan="3" bgcolor="#FFFFFF" style="padding:0 0 30px;">
                                    <p style="margin:30px; text-align:center; text-transform:uppercase; font-size:24px; line-height:30px; font-weight:bold; color:#484a42;">
                                        AFFIRMATION</p>
                                    <p style="margin:30px; text-align:center; text-transform:uppercase; font-size:24px; line-height:30px; font-weight:bold; color:#484a42;">
                                        SUJET
                                    </p>

                                    <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                        <tbody>

                                        <tr valign="top">


                                            <td width="30"><p style="margin:0; font-size:1px; line-height:1px;">
                                                    &nbsp;</p></td>
                                            <td colspan="3">
                                                <p style="font-size:16px; line-height:22px; font-weight:bold; color:#079e39; margin:0 0 5px;">
                                                    Merci pour votre message, ci-dessous, nous avons transmis celui-ci à
                                                    notre agences
{{--                                                    @if($agences != env('VAR_GLOB_WEB'))--}}
{{--                                                        pour le service {{ $service }}--}}
{{--                                                    @endif--}}
                                                </p>
                                                <p style="margin:20 0 35px; font-size:12px; line-height:18px; color:#333333;">

                                                    MESSAGE 1 MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1
                                                    {{--                                                    {!! $form_message !!}--}}
                                                </p>
                                            </td>
                                            <td width="30"><p style="margin:0; font-size:1px; line-height:1px;">
                                                    &nbsp;</p></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <p style="margin:0; border-top:2px solid #e5e5e5; font-size:5px; line-height:5px; margin:0 30px 29px;">
                                        &nbsp;</p>
                                    <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                        <tbody>
                                        <tr valign="top">
                                            <td width="30"><p style="margin:0; font-size:1px; line-height:1px;">
                                                    &nbsp;</p></td>
                                            <td>
                                                <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">
                                                    TEST COMPANY</p>
                                                <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">
                                                    MR/MME TEST TESTEUR
                                                </p>

                                                <p style="margin:0; color:#333333; font-size:11px; line-height:18px;">
                                                    Tel : 04 76 56 15 15<br>
                                                    Mail : <a href="mailto:web@groupe-mo.fr" target="_blank"
                                                              style="margin-bottom:20; color:#333333; text-decoration:none;">web@groupe-mo.fr</a>
                                                </p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </td>

                            </tr>
                            </tbody>
                        </table>

                    </td>
                </tr>
                <tr>
                    <td>
                        @if($agences == "Agence CMO - Grenoble")
                            <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence CMO - 94
                                rue des Moutonnées - 38120 Saint-Egrève - France</p>

                        @elseif ($agences == "Agence DMO - Chambéry")
                            <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence DMO - 130
                                Rue François Pollet - 73000 Chambéry - France</p>

                        @elseif ($agences == "Agence EMO - Nord Isère")
                            <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence EMO - ZA
                                Bel-air - 38110 Sainte-Blandine - France</p>

                        @else
                            <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">
                                Groupe MO "Service Web" - 94
                                rue des Moutonnées - 381120 Saint-Egrève - France</p>

                        @endif
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table>

</body>

