@extends('layouts.store')
@section('title', 'Profil Apotek')
@section('content')
    <section class='hero'>
        <span class='badge b-green'>Profil Resmi & Panduan Platform Web</span>
        <h1>Pengenalan Resmi Apotek Surya Pharma Medika: Layanan Kefarmasian Modern, Aman & Terpercaya</h1>
        <p>Website resmi untuk memudahkan pasien mengecek stok obat, memahami pembatasan obat terbatas, dan mengambil pesanan tanpa antre.</p>
        @if (Route::has('catalog.index'))<a class='btn btn-o' href='{{ route('catalog.index') }}'>Lihat Katalog Obat</a>@endif
        <a class='btn btn-o' href='{{ route('login') }}'>Masuk / Registrasi Akun</a>
    </section>
    <div class='grid g2'>
        <div class='card'><h3>Visi Apotek Kami</h3><p>Menjadi apotek komunitas rujukan terdepan yang memadukan keunggulan teknologi digital dengan pelayanan farmasi berbasis kepatuhan hukum, keamanan pasien, dan ketulusan konseling klinis.</p></div>
        <div class='card'><h3>Misi Pelayanan Kami</h3><p>Menyediakan sediaan farmasi yang terjamin keasliannya; menerapkan pengawasan kuota NIK untuk obat terbatas; memberikan edukasi penggunaan obat yang rasional.</p></div>
    </div>
    <div class='grid g2' style='margin-top:16px'>
        <div class='card'><h3>Jam Operasional</h3><p>Loket fisik: setiap hari 07.30 - 22.00 WIB<br>Konseling tatap muka APJ: Senin - Sabtu 08.00 - 20.00 WIB<br>Konseling daring via WhatsApp: Senin - Minggu 08.00 - 21.00 WIB</p></div>
        <div class='card'><h3>Lokasi Fisik</h3><p>Jl. Raya Medika No. 12, Kebayoran Baru, DKI Jakarta 12180. Area parkir luas dan akses kursi roda tersedia.</p><a class='btn btn-o' href='https://wa.me/6281234567890'>WhatsApp Apoteker Jaga</a></div>
    </div>
@endsection
