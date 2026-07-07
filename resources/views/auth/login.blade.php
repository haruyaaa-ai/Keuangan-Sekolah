@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h2 class="text-2xl mb-4">Login</h2>
    <form method="POST" action="{{ url('login') }}">
        @csrf
        <div class="mb-3"><label>Email</label><input type="email" name="email" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700" value="{{ old('email') }}"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700"></div>
        <div class="flex items-center justify-between"><button class="bg-blue-600 text-white px-4 py-2 rounded">Login</button>
        <a href="{{ route('auth.google') }}" class="text-sm text-blue-500">Login with Google</a></div>
    </form>
    <p class="mt-4 text-sm">Don't have account? <a href="{{ route('register') }}" class="text-blue-500">Register</a></p>
</div>
@endsection
