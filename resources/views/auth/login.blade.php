@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 py-12 px-4">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
        <h2 class="text-center text-3xl font-bold text-[#0079b5]">Login</h2>
        <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div>
                <label for="email" class="sr-only">email</label>
                <input id="email" name="email" type="email" required class="w-full px-3 py-2 border rounded-md" placeholder="Email Adress">
            </div>
            <div>
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" required class="w-full px-3 py-2 border rounded-md" placeholder="Password">
            </div>
            <button type="submit" class="w-full py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-[#0079b5] hover:bg-blue-700">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection