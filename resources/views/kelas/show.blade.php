@extends('layouts.app')
@section('content')
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">Detail Kelas</h2>
    <p><strong>Kelas:</strong> {{ $kelas->nama_kelas }}</p>
    <p><strong>Kompetensi Keahlian:</strong> {{ $kelas->kompetensi_keahlian }}</p>
    <div class="mt-4">
        <a href="{{ route('kelas.index') }}" class="text-blue-600">Kembali ke daftar kelas</a>
    </div>
</div>
@endsection