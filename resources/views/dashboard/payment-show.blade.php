@extends('layouts.app')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Detail Pembayaran</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <p><strong>Nama Siswa:</strong> {{ $pembayaran->siswa->nama }}</p>
            <p><strong>Tanggal Bayar:</strong> {{ $pembayaran->tgl_bayar?->format('d/m/Y') ?? '-' }}</p>
            <p><strong>Jenis Pembayaran:</strong> {{ ucfirst($pembayaran->jenis_pembayaran) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($pembayaran->status) }}</p>
            <p><strong>Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar) }}</p>
        </div>
        <div class="space-y-2">
            @if($pembayaran->spp)
                <p><strong>SPP:</strong> {{ $pembayaran->spp->tahun }} - Rp {{ number_format($pembayaran->spp->nominal) }}</p>
            @endif
            @if($pembayaran->biayaLainnya->isNotEmpty())
                <div>
                    <strong>Biaya Lainnya:</strong>
                    <ul class="list-disc list-inside mt-2">
                        @foreach($pembayaran->biayaLainnya as $item)
                            <li>{{ $item->nama_biaya }} x {{ $item->pivot->quantity }} = Rp {{ number_format($item->pivot->subtotal) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-6">
        <h3 class="text-lg font-semibold mb-3">Bukti Pembayaran</h3>
        @if($pembayaran->bukti)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($pembayaran->bukti as $img)
                    <div class="border rounded overflow-hidden">
                        <img src="{{ asset('storage/'.$img) }}" class="w-full h-48 object-cover" alt="Bukti Pembayaran">
                        <div class="p-3 bg-gray-50 dark:bg-gray-900">
                            <a href="{{ asset('storage/'.$img) }}" class="text-blue-600 hover:underline" download>Download bukti</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500">Tidak ada bukti pembayaran.</p>
        @endif
    </div>

    <div class="mt-6">
        <a href="{{ route('dashboard.siswa') }}" class="text-blue-600 hover:underline">Kembali ke dashboard siswa</a>
    </div>
</div>
@endsection