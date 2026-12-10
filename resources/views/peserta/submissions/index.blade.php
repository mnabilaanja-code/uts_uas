@extends('layouts.peserta')

@section('title', 'Riwayat Setoran - Sistem Limbah Organik')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Riwayat Setoran Peserta
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Riwayat Setoran Saya</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Menampilkan seluruh riwayat setoran botol &amp; kaleng milik <strong>{{ Auth::user()->name }}</strong>.
                </p>
            </div>
            <a href="{{ route('peserta.dashboard') }}" class="rounded-lg bg-[#7c1d38] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#61152b]">
                + Input Setoran Baru
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-4">
                <div class="text-xs font-medium text-slate-500">Total Setoran</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['total'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Menunggu Verifikasi</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['pending'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-4">
                <div class="text-xs font-medium text-slate-500">Disetujui</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['approved'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-4">
                <div class="text-xs font-medium text-slate-500">Saldo Poin Saat Ini</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ Auth::user()->points_balance }}</div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        <h2 class="mb-4 text-lg font-bold text-slate-900">Daftar Setoran Limbah</h2>

        @if ($submissions->isEmpty())
            <p class="text-sm text-slate-600">
                Anda belum memiliki riwayat setoran limbah.
                <a href="{{ route('peserta.dashboard') }}" class="font-semibold text-[#7c1d38] hover:underline">
                    Kirim setoran pertama Anda sekarang
                </a>.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                            <th class="px-3 py-2.5 font-semibold">#</th>
                            <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-3 py-2.5 font-semibold">Jenis Limbah</th>
                            <th class="px-3 py-2.5 font-semibold">Jumlah / Berat</th>
                            <th class="px-3 py-2.5 font-semibold">Status</th>
                            <th class="px-3 py-2.5 font-semibold">Poin</th>
                            <th class="px-3 py-2.5 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($submissions as $index => $submission)
                            <tr class="transition hover:bg-[#faf4f6]">
                                <td class="px-3 py-2.5 text-slate-500">{{ ($submissions->firstItem() ?? 1) + $index }}</td>
                                <td class="px-3 py-2.5 text-slate-600">{{ $submission->created_at->format('d M Y H:i') }}</td>
                                <td class="px-3 py-2.5 font-medium text-[#7c1d38]">{{ ucfirst($submission->waste_type) }}</td>
                                <td class="px-3 py-2.5 text-slate-700">{{ $submission->formattedMeasurement() }}</td>
                                <td class="px-3 py-2.5">
                                    @php
                                        $badgeClasses = match ($submission->status) {
                                            \App\Models\WasteSubmission::STATUS_APPROVED => 'bg-[#7c1d38] text-white',
                                            \App\Models\WasteSubmission::STATUS_REJECTED => 'bg-slate-200 text-slate-700',
                                            default => 'bg-[#f8eef1] text-[#7c1d38] ring-1 ring-[#e8cfd7]',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeClasses }}">
                                        {{ strtoupper($submission->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 font-medium text-slate-900">{{ $submission->points_earned }}</td>
                                <td class="px-3 py-2.5 text-slate-600">{{ $submission->notes ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($submissions->hasPages())
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#ead8dd] pt-4">
                    <span class="text-xs text-slate-500">
                        Halaman {{ $submissions->currentPage() }} dari {{ $submissions->lastPage() }}
                    </span>
                    <div class="flex gap-2">
                        @if ($submissions->onFirstPage())
                            <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-400">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $submissions->previousPageUrl() }}" class="rounded-lg border border-[#dcc2ca] px-3 py-1.5 text-xs font-medium text-[#7c1d38] hover:bg-[#f8eef1]">
                                Sebelumnya
                            </a>
                        @endif

                        @if ($submissions->hasMorePages())
                            <a href="{{ $submissions->nextPageUrl() }}" class="rounded-lg border border-[#dcc2ca] px-3 py-1.5 text-xs font-medium text-[#7c1d38] hover:bg-[#f8eef1]">
                                Berikutnya
                            </a>
                        @else
                            <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-400">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </section>
@endsection
