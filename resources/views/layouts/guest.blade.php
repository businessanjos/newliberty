<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link type="text/css" href="{{ asset('custom') }}/css/custom.css?id={{ config('version.version')}}" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paymentfont/1.1.2/css/paymentfont.min.css">
        @livewireStyles

    </head>
    <body>
        <div class="font-sans text-gray-900 antialiased">
            {{ $slot }}
        </div>
        <script src="{{ asset('vendor') }}/jquery/jquery.min.js" type="text/javascript"></script>

        <!-- Inputmask -->
        <script src="{{ asset('vendor/inputmask') }}/jquery.inputmask.js"></script>

        <script>
            $(document).ready(function(){
                $('#document').inputmask({
                    mask: ['999.999.999-99', '99.999.999/9999-99'],
                    removeMaskOnSubmit: true,
                });
                $('#cardExpiry').inputmask('99/9999');
                $('#cardCvc').inputmask('999[9]', {
                    removeMaskOnSubmit: true,
                });
                $('#postalCode').inputmask('99999-999', {
                    removeMaskOnSubmit: true,
                });
                $('#phone').inputmask('(99) 9 9999-9999', {
                    removeMaskOnSubmit: true,
                });
            });
        </script>

@livewireScripts
    </body>
</html>
