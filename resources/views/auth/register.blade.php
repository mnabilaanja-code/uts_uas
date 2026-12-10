@extends('layouts.app')

@section('title', 'Daftar Peserta - Sistem Limbah Organik (Botol & Kaleng)')

@section('content')
    <section class="mx-auto max-w-md overflow-hidden rounded-2xl border border-[#ead8dd] bg-white shadow-xs">
        <div class="h-1.5 bg-[#7c1d38]"></div>
        <div class="p-6 sm:p-8">
            <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                Role: Peserta
            </span>
            <h1 class="mt-3 text-xl font-bold text-slate-900">Registrasi Peserta</h1>
            <p class="mt-1 text-sm text-slate-600">Buat akun peserta untuk mulai berpartisipasi dalam pengelolaan limbah botol &amp; kaleng.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="peserta@contoh.com"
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
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                </div>

                <button type="submit" class="w-full cursor-pointer rounded-lg bg-[#7c1d38] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#61152b]">
                    Daftar sebagai Peserta
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#7c1d38] hover:underline">Login di sini</a>
            </p>
        </div>
    </section>
@endsection
