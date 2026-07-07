@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-sm">Total Siswa</h3>
        <div class="text-2xl font-bold">{{ $totalSiswa }}</div>
    </div>
    <div class="p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-sm">Uang Masuk Hari Ini</h3>
        <div class="text-2xl font-bold">Rp {{ number_format($todayIncome) }}</div>
    </div>
    <div class="p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-sm">Total Tunggakan</h3>
        <div class="text-2xl font-bold">{{ $tunggakan }}</div>
    </div>
    <div class="p-4 bg-white dark:bg-gray-800 rounded shadow">
        <h3 class="text-sm">Total Transaksi</h3>
        <div class="text-2xl font-bold">{{ $totalTransactions }}</div>
    </div>
</div>

<div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
        <h4 class="font-semibold mb-2">Pemasukan Bulanan</h4>
        <canvas id="lineChart"></canvas>
    </div>
    <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
        <h4 class="font-semibold mb-2">Jenis Pembayaran</h4>
        <canvas id="pieChart"></canvas>
    </div>
</div>

<div class="mt-6 bg-white dark:bg-gray-800 p-4 rounded shadow">
    <h3 class="text-lg font-semibold mb-4">Akses Cepat</h3>
    <div class="grid gap-3 md:grid-cols-3">
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('kelas.index') }}" class="block px-4 py-3 rounded bg-blue-600 text-white text-center">Kelas</a>
            <a href="{{ route('spp.index') }}" class="block px-4 py-3 rounded bg-blue-600 text-white text-center">SPP</a>
            <a href="{{ route('users.index') }}" class="block px-4 py-3 rounded bg-blue-600 text-white text-center">Users</a>
        @endif
        @if(in_array(Auth::user()->role, ['admin','petugas']))
            <a href="{{ route('pembayaran.index') }}" class="block px-4 py-3 rounded bg-green-600 text-white text-center">Pembayaran</a>
            <a href="{{ route('scanner') }}" class="block px-4 py-3 rounded bg-green-600 text-white text-center">Scanner</a>
        @endif
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('export.excel') }}" class="block px-4 py-3 rounded bg-indigo-600 text-white text-center">Export Excel</a>
            <a href="{{ route('export.pdf') }}" class="block px-4 py-3 rounded bg-indigo-600 text-white text-center">Export PDF</a>
        @endif
    </div>
</div>

<script>
    const monthly = @json($monthly);
    const jenis = @json($jenis);

    const months = Array.from({length:12}, (_,i)=> i+1);
    const data = months.map(m => monthly[m] ?? 0);

    new Chart(document.getElementById('lineChart'),{
        type: 'line',
        data: {
            labels: months,
            datasets: [{label:'Pemasukan',data:data,borderColor:'#3b82f6',fill:true}]
        }
    });

    new Chart(document.getElementById('pieChart'),{
        type: 'doughnut',
        data: { labels: Object.keys(jenis), datasets:[{data:Object.values(jenis), backgroundColor:['#10b981','#ef4444']}] }
    })
</script>

@endsection
