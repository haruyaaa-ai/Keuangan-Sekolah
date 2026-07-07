@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4"><h2 class="text-xl">Pembayaran</h2><a href="{{ route('pembayaran.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Input Pembayaran</a></div>
<form class="mb-4"><input name="q" value="{{ request('q') }}" class="p-2 rounded" placeholder="Search nama siswa"></form>
<div class="bg-white p-4 rounded shadow"><table class="w-full"><thead><tr><th>Tanggal</th><th>Siswa</th><th>Jenis</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>@foreach($list as $p)<tr class="border-t"><td>{{ $p->tgl_bayar }}</td><td>{{ $p->siswa->nama }}</td><td>{{ ucfirst($p->jenis_pembayaran) }}</td><td>Rp {{ number_format($p->jumlah_bayar) }}</td><td>{{ ucfirst($p->status) }}</td><td><a href="{{ route('pembayaran.show',$p) }}" class="text-blue-500">Detail</a> <a href="{{ route('pembayaran.edit',$p) }}" class="text-green-500 ml-2">Edit</a> <form action="{{ route('pembayaran.destroy',$p) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button></form></td></tr>@endforeach</tbody></table>
<div class="mt-3">{{ $list->links() }}</div></div>
@endsection
