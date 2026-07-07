@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
        <h2 class="text-xl font-semibold">Dashboard Siswa</h2>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
            Selamat datang, {{ $siswa->nama ?? Auth::user()->name }}.
        </p>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded">
                <p class="text-sm text-gray-500">NISN</p>
                <p class="text-xl font-semibold">{{ $siswa->nisn ?? '-' }}</p>
                <p class="text-sm text-gray-500 mt-3">Kelas</p>
                <p class="text-xl font-semibold">{{ $siswa->kelas?->nama_kelas ?? '-' }}</p>
            </div>
            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded">
                <p class="text-sm text-gray-500">Email</p>
                <p class="text-xl font-semibold">{{ Auth::user()->email }}</p>
                <div class="mt-4">
                    <h3 class="text-sm text-gray-500 mb-2">QR Code</h3>
                    <div class="bg-white p-3 rounded inline-block text-sm text-gray-600">
                        Kode identitas: {{ $siswa->nisn ?? Auth::user()->email }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
            <h3 class="text-lg font-semibold mb-3">Ringkasan Pembayaran</h3>
            <div class="grid gap-3">
                <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded">
                    <p class="text-sm text-gray-500">Total Bayar Lunas</p>
                    <p class="text-2xl font-semibold">Rp {{ number_format($totalPaid) }}</p>
                </div>
                <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded">
                    <p class="text-sm text-gray-500">Jumlah Tagihan Pending</p>
                    <p class="text-2xl font-semibold">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
            <h3 class="text-lg font-semibold mb-3">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('dashboard.siswa') }}" class="block w-full text-center bg-blue-600 text-white py-3 rounded">Refresh Riwayat</a>
                <a href="{{ route('dashboard.siswa') }}" class="block w-full text-center bg-gray-600 text-white py-3 rounded">Lihat QR Code</a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Riwayat Pembayaran</h3>

        @if($payments->isEmpty())
            <p class="text-sm text-gray-500">Belum ada riwayat pembayaran.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium">Tanggal</th>
                            <th class="px-4 py-2 text-left text-sm font-medium">Jenis</th>
                            <th class="px-4 py-2 text-left text-sm font-medium">Nominal</th>
                            <th class="px-4 py-2 text-left text-sm font-medium">Status</th>
                            <th class="px-4 py-2 text-left text-sm font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($payments as $payment)
                            <tr>
                                <td class="px-4 py-2 text-sm">{{ $payment->tgl_bayar ? \Carbon\Carbon::parse($payment->tgl_bayar)->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-2 text-sm">{{ ucfirst($payment->jenis_pembayaran) }}</td>
                                <td class="px-4 py-2 text-sm">Rp {{ number_format($payment->jumlah_bayar) }}</td>
                                <td class="px-4 py-2 text-sm">{{ ucfirst($payment->status ?? 'pending') }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <a href="{{ route('dashboard.siswa.payment.show', $payment) }}" class="text-blue-600 hover:underline">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
