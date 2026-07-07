@extends('layouts.app')
@section('content')
<div class="bg-white p-4 rounded shadow">
    <h2 class="text-xl mb-4">Detail User</h2>
    <p><strong>Nama:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
    <p><strong>Dibuat pada:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
    <div class="mt-4">
        <a href="{{ route('users.index') }}" class="text-blue-600">Kembali ke daftar user</a>
    </div>
</div>
@endsection