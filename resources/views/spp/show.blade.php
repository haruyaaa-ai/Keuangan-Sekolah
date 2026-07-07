@extends('layouts.app')
@section('content')
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">Detail SPP</h2>
    <p><strong>Tahun:</strong> {{ $spp->tahun }}</p>
    <p><strong>Nominal:</strong> Rp {{ number_format($spp->nominal) }}</p>
    <div class="mt-4">
        <a href="{{ route('spp.index') }}" class="text-blue-600">Kembali ke daftar SPP</a>
    </div>
</div>
@endsection