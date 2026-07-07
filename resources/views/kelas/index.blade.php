@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-xl">Data Kelas</h2>
    <a href="{{ route('kelas.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Tambah</a>
</div>

<form class="mb-4"><input name="q" value="{{ request('q') }}" class="p-2 rounded" placeholder="Search"></form>

<div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
    <table class="w-full table-auto">
        <thead><tr><th>Kelas</th><th>Kompetensi</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach($kelas as $k)
            <tr class="border-t"><td>{{ $k->nama_kelas }}</td><td>{{ $k->kompetensi_keahlian }}</td>
            <td><a href="{{ route('kelas.show',$k) }}" class="text-blue-500">Detail</a>
            <a href="{{ route('kelas.edit',$k) }}" class="text-blue-500 ml-2">Edit</a>
            <form action="{{ route('kelas.destroy',$k) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button></form></td></tr>
        @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $kelas->links() }}</div>
</div>
@endsection
