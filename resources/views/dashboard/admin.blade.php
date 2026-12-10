@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Limbah Organik')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Dashboard Admin
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Selamat Datang, {{ Auth::user()->name }}
                </h1>
                <p class="mt-1.5 max-w-2xl text-sm text-slate-600">
                    Pantau statistik setoran limbah <strong>Botol &amp; Kaleng</strong>, jumlah peserta, serta status verifikasi secara ringkas.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('admin.submissions.pending') }}"
                    class="rounded-lg bg-[#7c1d38] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#61152b]"
                >
                    Setoran Pending ({{ $stats['pending_count'] }})
                </a>
                <a
                    href="{{ route('admin.redemptions.index') }}"
                    class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
                >
                    Kelola Penukaran Poin ({{ $stats['total_redemptions'] }})
                </a>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Total Peserta Terdaftar</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($stats['total_peserta'], 0, ',', '.') }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Akun role peserta aktif</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Total Berat Kaleng Terkumpul</div>
                <div class="mt-1 text-2xl font-bold text-[#7c1d38]">{{ number_format($stats['total_kaleng_grams'], 0, ',', '.') }} gram</div>
                <div class="mt-1 text-[11px] text-slate-500">Dari setoran kaleng disetujui</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Total Botol Terkumpul</div>
                <div class="mt-1 text-2xl font-bold text-[#7c1d38]">{{ number_format($stats['total_botol_pcs'], 0, ',', '.') }} pcs</div>
                <div class="mt-1 text-[11px] text-slate-500">Dari setoran botol disetujui</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Pengajuan Masih Pending</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($stats['total_pending_requests'], 0, ',', '.') }}</div>
                <div class="mt-1 text-[11px] text-slate-500">
                    {{ $stats['pending_count'] }} setoran &bull; {{ $stats['pending_redemptions_count'] }} penukaran
                </div>
            </div>
        </div>
    </section>

    <section class="mb-6">
        @include('partials.waste-charts', [
            'botolCount' => $stats['botol_count'],
            'kalengCount' => $stats['kaleng_count'],
            'pendingCount' => $stats['pending_count'],
            'approvedCount' => $stats['approved_count'],
            'rejectedCount' => $stats['rejected_count'],
        ])
    </section>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        @include('admin.submissions._history-table', [
            'submissions' => $recentSubmissions,
            'selectedStatus' => $selectedStatus,
            'counts' => [
                'all' => $stats['total_submissions'],
                'pending' => $stats['pending_count'],
                'approved' => $stats['approved_count'],
                'rejected' => $stats['rejected_count'],
            ],
            'filterRoute' => 'admin.dashboard',
            'heading' => 'Riwayat Setoran Masuk',
            'subheading' => 'Filter setoran peserta berdasarkan status (pending, approved, rejected)',
        ])
    </section>
@endsection
