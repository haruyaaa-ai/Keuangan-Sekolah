@extends('layouts.app')
@section('content')
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">Detail Siswa</h2>
    <p><strong>Nama:</strong> {{ $siswa->nama }}</p>
    <p><strong>NISN:</strong> {{ $siswa->nisn }}</p>
    <p><strong>NIS:</strong> {{ $siswa->nis }}</p>
    <p><strong>Kelas:</strong> {{ $siswa->kelas?->nama_kelas ?? '-' }}</p>
    <p><strong>Alamat:</strong> {{ $siswa->alamat }}</p>
    <p><strong>No. Telp:</strong> {{ $siswa->no_telp }}</p>
    <p><strong>Email:</strong> {{ $siswa->user->email }}</p>
    <p><strong>SPP:</strong> {{ $siswa->spp ? $siswa->spp->tahun . ' - Rp ' . number_format($siswa->spp->nominal) : '-' }}</p>
    <div class="mt-4">
        <h4 class="font-semibold mb-2">QR Siswa</h4>
        <div class="inline-block rounded border border-gray-300 px-4 py-3 text-sm text-gray-600">
            Kode identitas: {{ $siswa->nisn }}
        </div>
    </div>
    <div class="mt-4"><a href="{{ route('siswa.index') }}" class="text-blue-600">Kembali ke daftar siswa</a></div>
</div>
@endsection
