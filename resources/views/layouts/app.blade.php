<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Backoffice Groupe MO') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Bootstrap core CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
              integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="/js/trumbowyg/ui/trumbowyg.min.css">
        <link rel="stylesheet" href="/js/trumbowyg/plugins/colors/ui/trumbowyg.colors.min.css">

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}"></script>

        <style>
            .table-manage{
                overflow-x: auto;
            }

            th{
                text-transform: uppercase;
            }

            .comeback {
                margin: 20px;
                color: white !important;
                text-transform: uppercase;
                font-weight: bold !important;
            }

            .caution {
                color: red;
                margin-top: 30px;
                margin-bottom: 10px;
            }

            .up{
                border: solid 0.5px lightgray;
                padding: 10px;
            }

            .validation {
                color: green;
                margin-bottom: 10px;
            }


            .add {
                margin: 30px;
                color: white !important;
                text-transform: uppercase;
                font-weight: bold !important;
            }

            .intro{
                padding-top: 30px;
            }

        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <div class="py-12">
                    <section class="text-center container">
{{--                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">--}}
{{--                            <div class="container">--}}
                {{ $slot }}
{{--                            </div>--}}
{{--                        </div>--}}
                    </section>
                </div>
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"
                integrity="sha384-q2kxQ16AaE6UbzuKqyBE9/u/KzioAlnx2maXQHiDX9d4/zp8Ok3f+M7DPm+Ib6IU"
                crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.min.js"
                integrity="sha384-pQQkAEnwaBkjpqZ8RU1fF1AKtTcHJwFl3pblpTlHXybJjHpMYo79HY3hIi4NKxyj"
                crossorigin="anonymous"></script>

        <script src="/js/trumbowyg/trumbowyg.min.js"></script>
        <script src="/js/trumbowyg/plugins/upload/trumbowyg.upload.min.js"></script>
        <script src="/js/trumbowyg/plugins/colors/trumbowyg.colors.min.js"></script>

        <script src="/js/editor.js"></script>
    </body>
</html>
<script>
    import Selectable from "../../../public/js/app";
    export default {
        components: {Selectable}
    }
</script>
