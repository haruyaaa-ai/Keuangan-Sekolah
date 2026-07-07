@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4"><h2 class="text-xl">Data Siswa</h2><a href="{{ route('siswa.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Tambah</a></div>
<form class="mb-4"><input name="q" class="p-2 rounded" placeholder="Search"></form>
<div class="bg-white dark:bg-gray-800 p-4 rounded shadow"><table class="w-full"><thead><tr><th>NISN</th><th>Nama</th><th>Kelas</th><th>Aksi</th></tr></thead>
<tbody>@foreach($siswa as $s)<tr class="border-t"><td>{{ $s->nisn }}</td><td>{{ $s->nama }}</td><td>{{ $s->kelas?->nama_kelas }}</td><td><a href="{{ route('siswa.show',$s) }}" class="text-blue-500">Detail</a><a href="{{ route('siswa.edit',$s) }}" class="text-blue-500 ml-2">Edit</a></td></tr>@endforeach</tbody></table>
<div class="mt-3">{{ $siswa->links() }}</div></div>
@endsection
