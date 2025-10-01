@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8">
  <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 transition-transform duration-500 hover:scale-[1.02]">
    
    {{-- Logo --}}
    <div class="flex justify-center mb-6">
      <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="h-16 w-auto drop-shadow-md">
    </div>

    <h1 class="text-center text-2xl font-bold text-gray-700 dark:text-gray-200 mb-6">
      Selamat Datang Kembali
    </h1>

    {{-- Status / Flash --}}
    @if (session('status'))
      <div class="mb-4 text-green-600 text-sm text-center animate-pulse">
        {{ session('status') }}
      </div>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf

      <div>
        <label class="block text-sm font-medium text-gray-600 dark:text-gray-300">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
          class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-600 dark:text-gray-300">Password</label>
        <input type="password" name="password" required
          class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
      </div>

      <div class="flex items-center justify-between text-sm">
        <label class="flex items-center text-gray-600 dark:text-gray-300">
          <input type="checkbox" name="remember" class="rounded border-gray-300 dark:border-gray-600">
          <span class="ml-2">Ingat saya</span>
        </label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline">Lupa Password?</a>
        @endif
      </div>

      <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Masuk
      </button>
    </form>

    <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
      Belum punya akun?
      <a href="{{ route('register') }}" class="text-indigo-600 hover:underline font-medium">Daftar sekarang</a>
    </p>
  </div>
</div>
@endsection
