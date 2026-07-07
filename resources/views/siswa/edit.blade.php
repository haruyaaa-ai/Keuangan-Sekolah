@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Edit Siswa</h2>
<form method="POST" action="{{ route('siswa.update',$siswa) }}" class="bg-white p-4 rounded">@csrf @method('PUT')
    <div class="mb-3"><label>Nama</label><input name="nama" value="{{ $siswa->nama }}" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Kelas</label><select name="kelas_id" class="w-full p-2 rounded"><option value="">--</option>@foreach($kelas as $k)<option value="{{ $k->id }}" @if($siswa->kelas_id==$k->id) selected @endif>{{ $k->nama_kelas }}</option>@endforeach</select></div>
    <div class="mb-3"><label>SPP</label><select name="spp_id" class="w-full p-2 rounded"><option value="">-- Pilih SPP --</option>@foreach($spps as $sp)<option value="{{ $sp->id }}" @selected($siswa->spp_id == $sp->id)>{{ $sp->tahun }} - Rp {{ number_format($sp->nominal) }}</option>@endforeach</select></div>
    <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="w-full p-2 rounded">{{ $siswa->alamat }}</textarea></div>
    <div class="mb-3"><label>No Telp</label><input name="no_telp" value="{{ $siswa->no_telp }}" class="w-full p-2 rounded"></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
</form>
@endsection
