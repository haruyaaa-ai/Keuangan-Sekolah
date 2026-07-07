@extends('layouts.app')
@section('content')
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">Detail Pembayaran</h2>
    <p><strong>Siswa:</strong> {{ $pembayaran->siswa->nama }}</p>
    <p><strong>Tanggal:</strong> {{ $pembayaran->tgl_bayar }}</p>
    <p><strong>Jenis:</strong> {{ ucfirst($pembayaran->jenis_pembayaran) }}</p>
    @if($pembayaran->jenis_pembayaran === 'spp' && $pembayaran->spp)
        <p><strong>SPP:</strong> {{ $pembayaran->spp->tahun }} - Rp {{ number_format($pembayaran->spp->nominal) }}</p>
    @endif
    <p><strong>Jumlah:</strong> Rp {{ number_format($pembayaran->jumlah_bayar) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($pembayaran->status) }}</p>
    <p><strong>Petugas:</strong> {{ $pembayaran->petugas?->name ?? '-' }}</p>

    @if($pembayaran->biayaLainnya->isNotEmpty())
        <div class="mt-4">
            <h4 class="font-semibold mb-2">Biaya Lainnya</h4>
            <table class="w-full text-left border-collapse">
                <thead><tr><th class="border-b py-2">Nama</th><th class="border-b py-2">Qty</th><th class="border-b py-2">Subtotal</th></tr></thead>
                <tbody>
                @foreach($pembayaran->biayaLainnya as $item)
                    <tr>
                        <td class="py-2">{{ $item->nama_biaya }}</td>
                        <td class="py-2">{{ $item->pivot->quantity }}</td>
                        <td class="py-2">Rp {{ number_format($item->pivot->subtotal) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($pembayaran->bukti)
        <div class="mt-4">
            <h4 class="font-semibold mb-2">Bukti</h4>
            <div class="grid grid-cols-3 gap-2">
                @foreach($pembayaran->bukti as $img)
                    <img src="{{ asset('storage/'.$img) }}" class="w-full h-32 object-cover rounded" alt="Bukti">
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-4"><a href="{{ route('pembayaran.index') }}" class="text-blue-600">Kembali ke daftar pembayaran</a></div>
</div>
@endsection
