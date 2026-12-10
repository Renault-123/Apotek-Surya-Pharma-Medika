<!doctype html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>@yield('title') - Surya Pharma Medika</title>
    <link href='https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Fraunces:wght@600;700&family=Source+Sans+3:wght@400;600&display=swap' rel='stylesheet'>
    <link rel='stylesheet' href='{{ asset('css/app-surya.css') }}'>
</head>
<body class='{{ trim($__env->yieldContent('bodyclass')) }}'>
    <div class='center'>
        <div class='authbox'>
            <p class='logo' style='text-align:center;font-size:20px'>@yield('brand', 'Surya Pharma Medika')</p>
            <div class='card' style='padding:28px'>
                @include('partials.flash')
                @yield('content')
            </div>
            <p class='muted' style='text-align:center'>@yield('footnote')</p>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
