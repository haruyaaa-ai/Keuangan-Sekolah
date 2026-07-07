@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Edit User</h2>
<form method="POST" action="{{ route('users.update',$user) }}" class="bg-white p-4 rounded">@csrf @method('PUT')
    <div class="mb-3"><label>Name</label><input name="name" value="{{ $user->name }}" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Email</label><input name="email" value="{{ $user->email }}" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Role</label><select name="role" class="w-full p-2 rounded"><option value="admin" @if($user->role=='admin') selected @endif>admin</option><option value="petugas" @if($user->role=='petugas') selected @endif>petugas</option><option value="siswa" @if($user->role=='siswa') selected @endif>siswa</option></select></div>
    <div class="mb-3"><label>Password (kosongkan jika tidak diubah)</label><input name="password" class="w-full p-2 rounded"></div>
    <button class="bg-green-600 text-white px-3 py-1 rounded">Update</button>
</form>
@endsection
