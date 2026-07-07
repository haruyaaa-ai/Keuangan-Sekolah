@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Tambah User</h2>
<form method="POST" action="{{ route('users.store') }}" class="bg-white p-4 rounded">
    @csrf
    <div class="mb-3"><label>Name</label><input name="name" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Email</label><input name="email" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Role</label><select name="role" class="w-full p-2 rounded"><option value="admin">admin</option><option value="petugas">petugas</option><option value="siswa">siswa</option></select></div>
    <div class="mb-3"><label>Password</label><input name="password" class="w-full p-2 rounded"></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Simpan</button>
</form>
@endsection
