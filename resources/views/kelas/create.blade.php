@extends('layouts.app')

@section('content')
<h2 class="text-xl mb-4">Tambah Kelas</h2>
<form method="POST" action="{{ route('kelas.store') }}" class="bg-white dark:bg-gray-800 p-4 rounded">
    @csrf
    <div class="mb-3"><label>Nama Kelas</label><input name="nama_kelas" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Kompetensi</label><input name="kompetensi_keahlian" class="w-full p-2 rounded"></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Simpan</button>
</form>
@endsection
