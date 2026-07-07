@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4"><h2 class="text-xl">Data SPP</h2><a href="{{ route('spp.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Tambah</a></div>
<form class="mb-4"><input name="q" value="{{ request('q') }}" class="p-2 rounded" placeholder="Search"></form>
<div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
    <table class="w-full"><thead><tr><th>Tahun</th><th>Nominal</th><th>Aksi</th></tr></thead>
    <tbody>@foreach($spps as $s)<tr class="border-t"><td>{{ $s->tahun }}</td><td>Rp {{ number_format($s->nominal) }}</td><td><a href="{{ route('spp.show',$s) }}" class="text-blue-500">Detail</a><a href="{{ route('spp.edit',$s) }}" class="text-blue-500 ml-2">Edit</a></td></tr>@endforeach</tbody></table>
    <div class="mt-3">{{ $spps->links() }}</div>
</div>
@endsection
