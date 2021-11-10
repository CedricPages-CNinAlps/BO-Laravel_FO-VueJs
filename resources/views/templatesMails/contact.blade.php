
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
                        <a href="http://groupe-mo.fr/" style="display:block; height:100px; margin:0 auto 30px;">
                            @if( $agences == 'Agence CMO')
                                <img src="https://scontent-cdt1-1.xx.fbcdn.net/v/t31.18172-8/15875279_1440949822611898_5004918354912189158_o.jpg?_nc_cat=105&ccb=1-5&_nc_sid=973b4a&_nc_ohc=f_blTiNVMN8AX9FEmIP&_nc_ht=scontent-cdt1-1.xx&oh=62d41a0f193644272c36c9a3033a09e0&oe=618C233B" height="100" alt="Agence CMO"
                                 style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence DMO')
                                <img src="/assets/logos/DMO.jpg" height="100" alt="Agence DMO"
                                 style="display:block; border:0; margin:0;">

                            @elseif ($agences == 'Agence EMO')
                                <img src="https://scontent-cdt1-1.xx.fbcdn.net/v/t31.18172-8/11035706_953218538051698_5058993436079347533_o.jpg?_nc_cat=101&ccb=1-5&_nc_sid=973b4a&_nc_ohc=0pARFyyxpxQAX9DjJQl&_nc_ht=scontent-cdt1-1.xx&oh=38131524da3d99810f9227e0f67abc2c&oe=618B9545" height="100" alt="Agence EMO"
                                 style="display:block; border:0; margin:0;">

                            @else
                                <img src="/logos/Groupe_MO.png" height="120" alt="Groupe MO"
                                 style="display:block; border:0; margin:0;">

                            @endif
                        </a>

                        <table cellpadding="0" cellspacing="0" border="0" width="100%">
                            <tbody>

                            <tr>

                                <td colspan="3" rowspan="3" bgcolor="#FFFFFF" style="padding:0 0 30px;">

                                    <p style="margin:30px; text-align:center; text-transform:uppercase; font-size:24px; line-height:30px; font-weight:bold; color:#484a42;">
                                        {{ $subject }}
                                    </p>
                                    <table cellpadding="0" cellspacing="0" border="0" width="100%">
                                        <tbody>

                                        <tr valign="top">


                                            <td width="30"><p style="margin:0; font-size:1px; line-height:1px;">
                                                    &nbsp;</p></td>
                                            <td colspan="3">
                                                <p style="font-size:16px; line-height:22px; font-weight:bold; color:#079e39; margin:0 0 5px;">
                                                    Merci pour votre message, ci-dessous, nous avons transmis celui-ci à
                                                    notre {{ $agences }}</p>
                                                <p style="margin:20 0 35px; font-size:12px; line-height:18px; color:#333333;">
                                                    {!! $form_message !!}</p>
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
                                                    {{ $company }}</p>
                                                <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">
                                                   {{ $gender }} {{ $firstname }} {{ $lastname }}</p>
{{--                                                <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">--}}
{{--                                                    {{ $name }}</p>--}}
                                                <p style="margin:0; color:#333333; font-size:11px; line-height:18px;">
                                                    Tel : {{ $mobilePhone }}<br>
                                                    Mail : <a href="mailto:{{ $email }}" target="_blank"
                                                              style="margin-bottom:20; color:#333333; text-decoration:none;">{{ $email }}</a>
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
                        @if($agences == 'Agence CMO')
                        <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence CMO - 94 rue des Moutonnées - 38120 Saint-Egrève - France</p>

                        @elseif ($agences == 'Agence DMO')
                        <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence DMO - 130 Rue François Pollet - 73000 Chambéry - France</p>

                        @elseif ($agences == 'Agence EMO')
                        <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Agence EMO - ZA Bel-air - 38110 Sainte-Blandine - France</p>

                        @else
                        <p style="margin:40 10px; color:#333333; font-size:11px; line-height:18px;">Groupe MO - 94 rue des Moutonnées - 381120 Saint-Egrève - France</p>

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

