<!doctype html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>@yield('title', 'Beranda') - Apotek Surya Pharma Medika</title>
    <link href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Fraunces:wght@600;700&family=Source+Sans+3:wght@400;600&display=swap' rel='stylesheet'>
    <link rel='stylesheet' href='{{ asset('css/app-surya.css') }}'>
    @stack('head')
</head>
<body>
    @include('partials.store-header')
    <main class='wrap'>
        @include('partials.flash')
        @yield('content')
    </main>
    @include('partials.store-footer')
    @stack('scripts')
</body>
</html>
