@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
    <h2 class="text-2xl mb-4">Register</h2>
    <form method="POST" action="{{ url('register') }}">
        @csrf
        <div class="mb-3"><label>Name</label><input type="text" name="name" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700" value="{{ old('name') }}"></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700" value="{{ old('email') }}"></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700"></div>
        <div class="mb-3"><label>Confirm Password</label><input type="password" name="password_confirmation" required class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700"></div>
        <div class="flex items-center justify-end"><button class="bg-green-600 text-white px-4 py-2 rounded">Register</button></div>
    </form>
    <p class="mt-4 text-sm">Already have account? <a href="{{ route('login') }}" class="text-blue-500">Login</a></p>
</div>
@endsection
