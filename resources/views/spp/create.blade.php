@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Tambah SPP</h2>
<form method="POST" action="{{ route('spp.store') }}" class="bg-white p-4 rounded">
    @csrf
    <div class="mb-3"><label>Tahun</label><input name="tahun" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Nominal</label><input name="nominal" class="w-full p-2 rounded" required></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Simpan</button>
</form>
@endsection
