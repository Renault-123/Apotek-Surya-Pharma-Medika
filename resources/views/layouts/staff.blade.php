<!doctype html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>@yield('title') - Surya Pharma Medika</title>
    <link href='https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap' rel='stylesheet'>
    <link rel='stylesheet' href='{{ asset('css/app-surya.css') }}'>
    @stack('head')
</head>
<body class='staff'>
<div class='shell'>
    @include('partials.staff-sidebar')
    <section class='main'>
        <div class='row sp' style='margin-bottom:18px'>
            <h1 style='margin:0'>@yield('title')</h1>
            <span class='muted'>Masuk sebagai <span class='badge b-green'>{{ ucfirst(auth()->user()->role) }}</span></span>
        </div>
        @include('partials.flash')
        @yield('content')
    </section>
</div>
@stack('scripts')
</body>
</html>
