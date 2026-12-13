@php
    $owner = auth()->user()->isOwner();
    $menu = [
        ['dashboard', 'Ringkasan', 'dashboard'],
        ['cashier.index', $owner ? 'Pesanan' : 'Kasir & pesanan', 'cashier.*'],
        ['returns.index', 'Retur & pembatalan', 'returns.*'],
    ];
    if ($owner) { $menu[] = ['expiry.index', 'Kedaluwarsa', 'expiry.*']; }
    $menu[] = ['medicines.index', 'Obat & kategori', 'medicines.*'];
    $menu[] = ['substitutes.index', 'Rekomendasi pengganti', 'substitutes.*'];
    if ($owner) { $menu[] = ['users.index', 'Pengguna', 'users.*']; }
    $shift = now()->hour < 15 ? 'Shift pagi · 08.00-15.00' : 'Shift siang · 15.00-22.00';
@endphp
<aside class='side'>
    <div class='logo' style='font-family:Fraunces,serif;font-size:20px;margin:6px 12px 18px'>Surya Pharma</div>
    @foreach ($menu as [$route, $label, $pattern])
        @if (Route::has($route))
            <a class='{{ request()->routeIs($pattern) ? 'on' : '' }}' href='{{ route($route) }}'>{{ $label }}</a>
        @endif
    @endforeach
    <div style='margin-top:auto'>
        <form method='POST' action='{{ route('logout') }}'>@csrf<button class='btn btn-o btn-sm' style='width:100%'>Keluar</button></form>
        <p class='muted'>{{ $shift }}</p>
    </div>
</aside>
