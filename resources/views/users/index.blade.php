@extends('layouts.app')
@section('content')
<div class="flex justify-between items-center mb-4"><h2 class="text-xl">Users</h2><a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Tambah</a></div>
<form class="mb-4"><input name="q" value="{{ request('q') }}" class="p-2 rounded" placeholder="Search"></form>
<div class="bg-white p-4 rounded shadow"><table class="w-full"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
<tbody>@foreach($users as $u)<tr class="border-t"><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td>
<td><a href="{{ route('users.show',$u) }}" class="text-blue-500">Detail</a>
<a href="{{ route('users.edit',$u) }}" class="text-blue-500 ml-2">Edit</a>
<form action="{{ route('users.destroy',$u) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="text-red-500 ml-2">Hapus</button></form></td></tr>@endforeach</tbody></table>
<div class="mt-3">{{ $users->links() }}</div></div>
@endsection
