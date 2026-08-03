<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@600;700&family=Roboto+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/ce_backlit_favicon.png') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>CHECKENGINE</title>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full font-sans text-gray-800 bg-gray-50 antialiased" x-data="checkEngine()">
    @include('partials.beranda.splash')
    @include('partials.beranda.toast')

    <div class="min-h-full flex flex-col justify-between">
        <div>
            @include('partials.beranda.navbar')
            @include('partials.beranda.hero')

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 space-y-6">
                @include('partials.beranda.panel-input')
                @include('partials.beranda.panel-hasil')
            </main>
        </div>

        @include('partials.beranda.footer')
    </div>

</body>
</html>
