@extends('layouts.staff')
@section('title', 'Pengguna')
@section('content')
<div class='card'>
    <form class='row' method='GET' style='margin-bottom:12px'>
        <input class='input' name='q' value='{{ request('q') }}' placeholder='Cari nama atau email'>
        <select class='input' name='role' style='max-width:180px'>
            <option value=''>Semua peran</option>
            @foreach (['pelanggan', 'kasir', 'owner'] as $r)<option value='{{ $r }}' @selected(request('role') === $r)>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <button class='btn'>Cari</button>
        <a class='btn btn-o' href='{{ route('users.create') }}'>+ Tambah</a>
    </form>
    <table class='t'>
        <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th class='r'>Aksi</th></tr>
        @forelse ($users as $u)
            <tr>
                <td>{{ $u->name }}</td><td>{{ $u->email }}</td>
                <td><span class='badge b-blue'>{{ ucfirst($u->role) }}</span></td>
                <td><span class='badge {{ $u->status === 'aktif' ? 'b-green' : 'b-gray' }}'>{{ ucfirst($u->status) }}</span></td>
                <td class='r'><a class='btn btn-o btn-sm' href='{{ route('users.edit', $u) }}'>Ubah</a>
                    <form method='POST' action='{{ route('users.destroy', $u) }}' style='display:inline' onsubmit='return confirm(&quot;Hapus pengguna ini?&quot;)'>@csrf @method('DELETE')<button class='btn btn-d btn-sm'>Hapus</button></form></td>
            </tr>
        @empty
            <tr><td colspan='5' class='muted'>Belum ada data.</td></tr>
        @endforelse
    </table>
    {{ $users->links('pagination::simple-bootstrap-3') }}
</div>
@endsection
