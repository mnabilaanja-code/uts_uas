@extends('layouts.app')

@section('title', 'Beranda - Sistem Limbah Organik (Botol & Kaleng)')

@section('content')
    <section class="overflow-hidden rounded-2xl border border-[#ead8dd] bg-white shadow-xs">
        <div class="border-b border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-8 sm:p-10">
            <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                Fondasi Sistem
            </span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Sistem Pengelolaan Limbah Organik (Botol &amp; Kaleng)
            </h1>
            <p class="mt-3 max-w-2xl text-sm text-slate-600 sm:text-base">
                Aplikasi monolit Laravel 12 dengan autentikasi manual berbasis <code class="rounded bg-[#f8eef1] px-1.5 py-0.5 text-xs text-[#7c1d38]">Auth</code> facade,
                pencatatan setoran Botol &amp; Kaleng dinamis, serta grafik statistik dashboard.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#7c1d38] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#61152b]">
                        Buka Dashboard ({{ ucfirst(Auth::user()->role) }})
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#7c1d38] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#61152b]">
                        Daftar sebagai Peserta
                    </a>
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-[#f8eef1] hover:text-[#7c1d38]">
                        Login ke Akun
                    </a>
                @endauth
            </div>
        </div>

        <div class="grid gap-4 p-6 sm:grid-cols-3 sm:p-8">
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-5">
                <span class="inline-flex rounded-full bg-[#f2dfe5] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">Peserta</span>
                <h3 class="mt-2.5 text-sm font-bold text-slate-900">Registrasi Khusus Peserta</h3>
                <p class="mt-1 text-xs text-slate-600">
                    Pendaftaran mandiri otomatis ditetapkan memiliki role <strong>peserta</strong> untuk keamanan hak akses.
                </p>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-5">
                <span class="inline-flex rounded-full bg-[#f2dfe5] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">Setoran Dinamis</span>
                <h3 class="mt-2.5 text-sm font-bold text-slate-900">Botol (pcs) &amp; Kaleng (gram)</h3>
                <p class="mt-1 text-xs text-slate-600">
                    Formulir menyesuaikan satuan input secara otomatis sesuai jenis limbah yang dipilih peserta.
                </p>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-5">
                <span class="inline-flex rounded-full bg-[#f2dfe5] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">Analitik</span>
                <h3 class="mt-2.5 text-sm font-bold text-slate-900">Grafik &amp; Riwayat Terisolasi</h3>
                <p class="mt-1 text-xs text-slate-600">
                    Dashboard dilengkapi Donut &amp; Bar Chart bernuansa burgundi untuk memantau komposisi limbah dan status verifikasi.
                </p>
            </div>
        </div>
    </section>
@endsection
