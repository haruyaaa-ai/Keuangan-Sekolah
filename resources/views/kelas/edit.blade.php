@extends('layouts.app')

@section('content')
<h2 class="text-xl mb-4">Edit Kelas</h2>
<form method="POST" action="{{ route('kelas.update',$kelas) }}" class="bg-white dark:bg-gray-800 p-4 rounded">
    @csrf @method('PUT')
    <div class="mb-3"><label>Nama Kelas</label><input name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Kompetensi</label><input name="kompetensi_keahlian" value="{{ $kelas->kompetensi_keahlian }}" class="w-full p-2 rounded"></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
</form>
@endsection
