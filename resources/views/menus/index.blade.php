@extends('layout')

@section('content')
    @if (session('sukses'))
        <p class="sukses">{{ session('sukses') }}</p>
    @endif

    <p><a class="tombol" href="{{ route('menus.create') }}">Tambah menu</a></p>

    <div class="tabel">
        <table>
            <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $menu->nama }}<small>{{ $menu->deskripsi }}</small></td>
                    <td>{{ $menu->kategori }}</td>
                    <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="aksi">
                        <a href="{{ route('menus.edit', $menu) }}">Edit</a>
                        <form method="POST" action="{{ route('menus.destroy', $menu) }}"
                              onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada menu. Klik “Tambah menu”.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
