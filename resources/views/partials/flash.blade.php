@foreach (['success' => 'a-ok', 'error' => 'a-err', 'warning' => 'a-warn'] as $key => $css)
    @if (session($key))
        <div class='alert {{ $css }}'>{{ session($key) }}</div>
    @endif
@endforeach
