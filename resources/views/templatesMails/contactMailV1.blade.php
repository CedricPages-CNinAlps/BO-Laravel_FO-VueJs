<body style="margin: 0; padding: 0; -webkit-text-size-adjust: none; text-size-adjust: none; background-color: white; ">
<table class="nl-container" role="presentation" style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
    <tbody>
    <tr>
        <td>
            {{--            Bloc logo --}}
            <table align="center" class="row row-1" role="presentation"
                   style="mso-table-lspace: 0; mso-table-rspace: 0; height: 120px; width: 300px">
                <tbody>
                <tr>
                    <td>
                        <table align="center" class="row-content stack" role="presentation"
                               style="mso-table-lspace: 0; mso-table-rspace: 0; color: #000000; height: 120px">
                            <tbody>
                            <tr>
                                <td class="column column-1"
                                    style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: left; padding: 5px 10px 5px 10px; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px;">
                                    <table class="image_block" role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; height: 120px">
                                        <tr>
                                            <td style="width:100%;padding-right:0px;padding-left:0px;">
                                                <a href="https://www.groupe-demo.example" target="_blank">
                                                    <div align="center" style="line-height:10px">
                                                        {{--                                                        @if( $agences == config('groupemo.agences.villenord'))--}}
                                                        {{--                                                            <img src="{{ config('app.url') }}/assets/logos/logo-agence-nord.jpg"--}}
                                                        {{--                                                                 alt="Agence AMN"--}}
                                                        {{--                                                                 height="100"--}}
                                                        {{--                                                                 style="display: block;">--}}
                                                        {{--                                                        @elseif ($agences == config('groupemo.agences.montsud'))--}}
                                                        {{--                                                            <img src="{{ config('app.url') }}/assets/logos/logo-agence-sud.jpg"--}}
                                                        {{--                                                                 alt="Agence AMS"--}}
                                                        {{--                                                                 height="100"--}}
                                                        {{--                                                                 style="display: block;">--}}
                                                        {{--                                                        @else--}}
                                                        <img
                                                            src="{{ config('app.url') }}/assets/logos/logo-groupe.svg"
                                                            alt="Groupe Démo"
                                                            height="100"
                                                            width="100"
                                                            style="display: block">
                                                        {{--                                                        @endif--}}
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
            {{--            Bloc devise --}}
            <table align="center" class="row row-2" role="presentation"
                   style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                <tbody>
                <tr>
                    <td>
                        <table align="center" class="row-content stack" role="presentation"
                               style="mso-table-lspace: 0; mso-table-rspace: 0; color: #000000; width: 680px">
                            <tbody>
                            <tr>
                                <td class="column column-1"
                                    style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: center; vertical-align: center; padding: 5px 10px 5px 10px; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px; width: 680px">

                                    <table class="heading_block" role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                                        <tr>
                                            <td style="text-align:center;">
                                                <h1 style="margin: 0; color: #079e39; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 30px; font-weight: 700; letter-spacing: 10px; line-height: 120%; text-align: center; margin-top: 0; margin-bottom: 0;">
                                                    Bâtisseurs,</h1>
                                                <h1 style="margin: 0; color: #079e39; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 30px; font-weight: 700; letter-spacing: 10px; line-height: 120%; text-align: center; margin-top: 0; margin-bottom: 0;">
                                                    bienvenue chez vous !</h1>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
            {{--            Bloc confirmation--}}
            <table align="center" class="row row-3" role="presentation"
                   style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                <tbody>
                <tr>
                    <td>
                        <table align="center" class="row-content stack" role="presentation"
                               style="mso-table-lspace: 0; mso-table-rspace: 0; color: #000000; width: 680px;">
                            <tbody>
                            <tr>
                                <td class="column column-1"
                                    style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: left; vertical-align: top; padding: 5px 10px 5px 10px; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px; width: 680px">
                                    <table class="heading_block" role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                                        <tr>
                                            <td style="text-align:center;width:100%;">
                                                <h1 style="margin: 0; color: #079e39; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 21px; font-weight: 700; line-height: 160%; text-align: center; margin-top: 5px; margin-bottom: 5px;">
                                                    Merci pour votre message, ci-dessous, nous avons transmis <br>celui-ci
                                                    à
                                                    notre Service WEB
                                                    {{--                                                    <u>{{ $agences }}--}}
                                                    {{--                                                        @if($agences != config('groupemo.agences.web'))--}}
                                                    {{--                                                            pour le service {{ $service }}--}}
                                                    {{--                                                        @endif--}}
                                                    {{--                                                    </u>--}}
                                                </h1>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
            {{--            Bloc contenu client--}}
            <table align="center" class="row row-4" role="presentation"
                   style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                <tbody>
                <tr>
                    <td>
                        <table align="center" class="row-content stack" role="presentation"
                               style="mso-table-lspace: 0; mso-table-rspace: 0; color: #000000; width: 680px; background-color: #f0f2ea;">
                            <tbody>
                            <tr>
                                <td class="column column-1"
                                    style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: left; vertical-align: top; padding: 5px 10px 5px 10px; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px; width: 680px">
                                    <table class="heading_block" role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                                        <tr>
                                            <td style="text-align:center;width:100%;">
                                                                                                <h1 style="margin: 0; color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 21px; font-weight: 700; line-height: 200%; text-align: center;">AFFIRMATION</h1>
                                                                                                <h1 style="margin: 0; color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 21px; font-weight: 700; line-height: 200%; text-align: center;">OBJET</h1>
{{--                                                <h1 style="margin: 0; color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 21px; font-weight: 700; line-height: 200%; text-align: center;">{{$affirmation}}</h1>--}}
{{--                                                <h1 style="margin: 0; color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 21px; font-weight: 700; line-height: 200%; text-align: center;">{{$subject}}</h1>--}}
                                            </td>
                                        </tr>
                                    </table>
                                    <table class="heading_block" role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px">
                                        <tr>
                                            <td style="text-align:center;width:680px;">
                                                <p style="color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 16px; line-height: 150%; text-align: center; margin : 10px 5px 10px 5px;">
                                                    MESSAGE 1 MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE
                                                    1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE
                                                    1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE
                                                    1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE
                                                    1MESSAGE 1MESSAGE 1MESSAGE 1MESSAGE 1</p>
                                                {{--                                                <p style="margin: 0; color: #050606; direction: ltr; font-family: 'Roboto', sans-serif; font-size: 16px; line-height: 150%; text-align: center; margin-top: 20px; margin-bottom: 20px;"> {!! $form_message !!}</p>--}}
                                            </td>
                                        </tr>
                                    </table>
                                    <table border="0" cellpadding="10" cellspacing="0" class="text_block"
                                           role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; word-break: break-word; width: 680px">
                                        <tr>
                                            <td>
                                                <div style="font-family: sans-serif">
                                                    <div
                                                        style="font-size: 12px; mso-line-height-alt: 14.399999999999999px; color: #079e39; line-height: 1.2; text-align:center;">
                                                        <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">
                                                            SOCIETE, MR/MME
                                                             PREMON NOM</p>
                                                        <p style="margin:0; color:#333333; font-size:11px; line-height:18px;text-align:center">
                                                            Tel : <a
                                                                href="tel:01 23 45 67 89" target="_blank"
                                                                style="margin-bottom:20; color:#333333">04 76 56 15
                                                                15</a>
                                                            - Mail : <a
                                                                href="mailto:web@groupe-demo.example" target="_blank"
                                                                style="margin-bottom:20; color:#333333">web@groupe-demo.example</a>
                                                        </p>
                                                        {{--                                                        <p style="margin:0 0 4px; font-weight:bold; color:#333333; font-size:14px; line-height:22px;">--}}
                                                        {{--                                                            {{ $company }}, {{ $gender }}--}}
                                                        {{--                                                             {{ $firstname }} {{ $lastname }}</p>--}}
                                                        {{--                                                        <p style="margin:0; color:#333333; font-size:11px; line-height:18px;text-align:center">--}}
                                                        {{--                                                            Tel : <a--}}
                                                        {{--                                                                href="tel:{{ $mobilePhone }}" target="_blank"--}}
                                                        {{--                                                                style="margin-bottom:20; color:#333333">{{ $mobilePhone }}</a>--}}
                                                        {{--                                                            - Mail : <a--}}
                                                        {{--                                                                href="mailto:{{ $email }}" target="_blank"--}}
                                                        {{--                                                                style="margin-bottom:20; color:#333333">{{ $email }}</a>--}}
                                                        {{--                                                        </p>--}}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
            {{--            Bloc signature (adresse + QR-code + Logos reseaux sociaux) --}}
            <table align="center" class="row row-5" role="presentation"
                   style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px; border: none !important;">
                <tbody>
                <tr>
                    <td>
                        <table align="center" class="row-content stack" role="presentation"
                               style="mso-table-lspace: 0; mso-table-rspace: 0; color: #000000; width: 680px;">
                            <tbody>
                            <tr>
                                <td class="column column-1"
                                    style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: left; vertical-align: top; padding: 5px; width: 680px">
                                    <table border="0" cellpadding="10" cellspacing="0" class="text_block"
                                           role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; word-break: break-word; width: 680px">
                                        <tr>
                                            <td>
                                                <div style="font-family: sans-serif">
                                                    <div
                                                        style="font-size: 12px; mso-line-height-alt: 14.399999999999999px; color: #079e39; line-height: 1.2; font-family: 'Roboto', sans-serif;">
                                                        {{--                                                        @if($agences == config('groupemo.agences.villenord'))--}}
                                                        {{--                                                            <p style="margin: 0; font-size: 14px; text-align: center;">--}}
                                                        {{--                                                                Agence AMN - 94--}}
                                                        {{--                                                                rue des Moutonnées - 99120 Saint-Exemple - France</p>--}}
                                                        {{--                                                        @elseif ($agences == config('groupemo.agences.montsud'))--}}
                                                        {{--                                                            <p style="margin: 0; font-size: 14px; text-align: center;">--}}
                                                        {{--                                                                Agence AMS - 130--}}
                                                        {{--                                                                Rue François Pollet - 99730 Montsud - France</p>--}}
                                                        {{--                                                        @else--}}
                                                        <p style="margin: 0; font-size: 14px; text-align: center;">
                                                            Groupe Démo {{config('groupemo.agences.web')}} - 94
                                                            rue des Moutonnées - 381120 Saint-Exemple - France</p>
                                                        {{--                                                        @endif--}}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                    <table class="text_block"
                                           role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; word-break: break-word; width: 680px; margin: auto">
                                        <tr>
                                            <td class="column column-1"
                                                style="mso-table-lspace: 0; mso-table-rspace: 0; font-weight: 400; text-align: left; vertical-align: top; padding-left: 10px; padding-right: 10px; padding-bottom: 5px; border-top: 0px; border-right: 0px; border-bottom: 0px; border-left: 0px; width: 220px">
                                                <table class="image_block" role="presentation"
                                                       style="mso-table-lspace: 0; mso-table-rspace: 0; width: 220px"
                                                       align="center">
                                                    <tr>
                                                        <td style="width:100%;padding-right:0px;padding-left:0px;">
                                                            <div align="center" style="line-height:10px">
                                                                {{--                                                                @if( $agences == config('groupemo.agences.villenord'))--}}
                                                                {{--                                                                    <a href="https://www.example.org/qr-agence-nord" target="_blank">--}}
                                                                {{--                                                                        <img--}}
                                                                {{--                                                                            src="{{ config('app.url') }}/images/import/qrcode/20220309095748.png"--}}
                                                                {{--                                                                            height="120"--}}
                                                                {{--                                                                            alt="QR-Code Agence AMN"--}}
                                                                {{--                                                                            style="display: block;"/>--}}
                                                                {{--                                                                    </a>--}}
                                                                {{--                                                                @elseif ($agences == config('groupemo.agences.montsud'))--}}
                                                                {{--                                                                    <a href="https://www.example.org/qr-agence-sud" target="_blank">--}}
                                                                {{--                                                                        <img--}}
                                                                {{--                                                                            src="{{ config('app.url') }}/images/import/qrcode/20220309095816.png"--}}
                                                                {{--                                                                            height="120"--}}
                                                                {{--                                                                            alt="QR-Code Agence AMS"--}}
                                                                {{--                                                                            style="display: block;"/>--}}
                                                                {{--                                                                    </a>--}}
                                                                {{--                                                                @else--}}
                                                                <a href="https://qrco.de/GroupeDemo" target="_blank">
                                                                    <img
                                                                        src="{{ config('app.url') }}/images/import/qrcode/20220309095859.png"
                                                                        height="120"
                                                                        alt="QR-Code Groupe Démo"
                                                                        style="display: block;"/>
                                                                </a>
                                                                {{--                                                                @endif--}}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                    <table border="0" cellpadding="10" cellspacing="0" class="social_block"
                                           role="presentation"
                                           style="mso-table-lspace: 0; mso-table-rspace: 0; width: 680px;">
                                        <tr>
                                            <td>
                                                <table align="center" class="social-table" role="presentation"
                                                       style="display: table; padding-right: 5px; padding-left: 5px">
                                                    <tr>
                                                        <td align="center"><a
                                                                href="https://www.linkedin.com/company/groupe-demo-exemple"
                                                                target="_blank"><img
                                                                    alt="Linkedin" height="32"
                                                                    src="{{ config('app.url') }}/images/import/networks/20220309080136.svg"
                                                                    style="padding-right: 10px; padding-left: 10px"
                                                                    title="linkedin" width="32"/></a></td>
                                                        <td align="center">
                                                            {{--                                                            @if( $agences == config('groupemo.agences.villenord'))--}}
                                                            {{--                                                                <a--}}
                                                            {{--                                                                    href="https://www.facebook.com/exemple-agence-nord"--}}
                                                            {{--                                                                    target="_blank"><img--}}
                                                            {{--                                                                        alt="Facebook AMN" height="32"--}}
                                                            {{--                                                                        src="{{ config('app.url') }}/images/import/networks/20220309080107.svg"--}}
                                                            {{--                                                                        style="padding-right: 10px; padding-left: 10px"--}}
                                                            {{--                                                                        title="facebook" width="32"/></a>--}}
                                                            {{--                                                            @elseif ($agences == config('groupemo.agences.montsud'))--}}
                                                            {{--                                                                <a--}}
                                                            {{--                                                                    href="https://www.facebook.com/exemple-agence-sud"--}}
                                                            {{--                                                                    target="_blank"><img--}}
                                                            {{--                                                                        alt="Facebook AMS" height="32"--}}
                                                            {{--                                                                        src="{{ config('app.url') }}/images/import/networks/20220309080107.svg"--}}
                                                            {{--                                                                        style="padding-right: 10px; padding-left: 10px"--}}
                                                            {{--                                                                        title="facebook" width="32"/></a>--}}
                                                            {{--                                                            @else--}}
                                                            <a
                                                                href="https://www.facebook.com/exemple-agence-nord"
                                                                target="_blank"><img
                                                                    alt="Facebook Groupe Démo" height="32"
                                                                    src="{{ config('app.url') }}/images/import/networks/20220309080107.svg"
                                                                    style="padding-right: 10px; padding-left: 10px"
                                                                    title="facebook" width="32"/></a>
                                                            {{--                                                            @endif--}}
                                                        </td>
                                                        <td align="center"><a
                                                                href="https://www.instagram.com/groupe_demo_exemple/"
                                                                target="_blank"><img
                                                                    alt="Instagram" height="32"
                                                                    src="{{ config('app.url') }}/images/import/networks/20220309112252.svg"
                                                                    style="padding-right: 10px; padding-left: 10px"
                                                                    title="instagram" width="32"/></a></td>
                                                    </tr>
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </tbody>
</table><!-- End -->
</body>
