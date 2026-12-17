@extends('layout')

@section('content')
    <h2>{{ $menu->exists ? 'Edit menu' : 'Tambah menu' }}</h2>

    @if ($errors->any())
        <ul class="galat">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $menu->exists ? route('menus.update', $menu) : route('menus.store') }}">
        @csrf
        @if ($menu->exists)
            @method('PUT')
        @endif

        <label>Nama
            <input name="nama" value="{{ old('nama', $menu->nama) }}" maxlength="100" required>
        </label>
        <label>Kategori
            <select name="kategori">
                @foreach (['Makanan', 'Minuman', 'Camilan'] as $kategori)
                    <option @selected(old('kategori', $menu->kategori) === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
        </label>
        <label>Harga (Rp)
            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" min="0" required>
        </label>
        <label>Deskripsi (opsional)
            <textarea name="deskripsi" maxlength="500">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </label>

        <button class="tombol">Simpan</button>
        <a href="{{ route('menus.index') }}">Batal</a>
    </form>
@endsection
