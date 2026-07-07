@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Tambah Siswa</h2>
<form method="POST" action="{{ route('siswa.store') }}" class="bg-white p-4 rounded">
    @csrf
    <div class="mb-3"><label>Email</label><input name="email" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>NISN</label><input name="nisn" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>NIS</label><input name="nis" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Nama</label><input name="nama" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Kelas</label><select name="kelas_id" class="w-full p-2 rounded"><option value="">--</option>@foreach($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>@endforeach</select></div>
    <div class="mb-3"><label>SPP</label><select name="spp_id" class="w-full p-2 rounded"><option value="">-- Pilih SPP --</option>@foreach($spps as $sp)<option value="{{ $sp->id }}">{{ $sp->tahun }} - Rp {{ number_format($sp->nominal) }}</option>@endforeach</select></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Simpan</button>
</form>
@endsection
