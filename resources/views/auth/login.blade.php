@extends('layouts.app')

@section('title', 'Login - Sistem Limbah Organik (Botol & Kaleng)')

@section('content')
    <section class="mx-auto max-w-md overflow-hidden rounded-2xl border border-[#ead8dd] bg-white shadow-xs">
        <div class="h-1.5 bg-[#7c1d38]"></div>
        <div class="p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900">Masuk ke Sistem</h1>
            <p class="mt-1 text-sm text-slate-600">Silakan login menggunakan email dan kata sandi Anda.</p>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="nama@contoh.com"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600" for="remember">
                    <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="rounded border-slate-300 text-[#7c1d38] focus:ring-[#7c1d38]">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full cursor-pointer rounded-lg bg-[#7c1d38] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#61152b]">
                    Login
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Belum punya akun peserta?
                <a href="{{ route('register') }}" class="font-semibold text-[#7c1d38] hover:underline">Daftar di sini</a>
            </p>
        </div>
    </section>
@endsection
