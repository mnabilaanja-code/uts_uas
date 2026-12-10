@extends('layouts.admin')

@section('title', 'Kelola Penukaran Poin - Panel Admin')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Manajemen Pencairan Poin
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Kelola Penukaran Poin</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Setujui pencairan (<strong>completed</strong>) atau tolak pengajuan (<strong>rejected</strong>). Penolakan otomatis mengembalikan poin ke saldo peserta.
                </p>
            </div>
            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
            >
                &larr; Kembali ke Dashboard
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Menunggu Proses</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['pending'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Selesai (Completed)</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['completed'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Ditolak (Refund)</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['rejected'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Total Dicairkan</div>
                <div class="mt-1 text-2xl font-bold text-[#7c1d38]">
                    Rp {{ number_format($summary['completed_rupiah'], 0, ',', '.') }}
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">Daftar Pengajuan Penukaran Poin</h2>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.redemptions.index') }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedStatus === null ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Semua ({{ $summary['total'] }})
                </a>
                <a
                    href="{{ route('admin.redemptions.index', ['status' => \App\Models\PointRedemption::STATUS_PENDING]) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedStatus === \App\Models\PointRedemption::STATUS_PENDING ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Pending ({{ $summary['pending'] }})
                </a>
                <a
                    href="{{ route('admin.redemptions.index', ['status' => \App\Models\PointRedemption::STATUS_COMPLETED]) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedStatus === \App\Models\PointRedemption::STATUS_COMPLETED ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Completed ({{ $summary['completed'] }})
                </a>
                <a
                    href="{{ route('admin.redemptions.index', ['status' => \App\Models\PointRedemption::STATUS_REJECTED]) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedStatus === \App\Models\PointRedemption::STATUS_REJECTED ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Rejected ({{ $summary['rejected'] }})
                </a>
            </div>
        </div>

        @if ($redemptions->isEmpty())
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-6 text-center text-sm text-slate-600">
                Belum ada pengajuan penukaran poin pada filter ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                            <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-3 py-2.5 font-semibold">Peserta</th>
                            <th class="px-3 py-2.5 font-semibold">Metode &amp; Catatan</th>
                            <th class="px-3 py-2.5 font-semibold">Poin / Nominal</th>
                            <th class="px-3 py-2.5 font-semibold">Status</th>
                            <th class="px-3 py-2.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($redemptions as $redemption)
                            <tr class="transition hover:bg-[#faf4f6]">
                                <td class="px-3 py-3 align-top text-slate-600">
                                    {{ $redemption->created_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-3 py-3 align-top">
                                    <div class="font-medium text-slate-900">{{ $redemption->user?->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $redemption->user?->email ?? '' }}</div>
                                    <div class="text-xs font-medium text-[#7c1d38]">Saldo: {{ $redemption->user?->points_balance ?? 0 }} poin</div>
                                </td>
                                <td class="px-3 py-3 align-top">
                                    <div class="font-medium text-slate-900">{{ $redemption->reward_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $redemption->notes ?: 'Tanpa catatan peserta' }}</div>
                                    @if ($redemption->admin_notes)
                                        <div class="mt-1 text-xs text-[#7c1d38]">Admin: {{ $redemption->admin_notes }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-3 align-top">
                                    <div class="font-semibold text-[#7c1d38]">{{ $redemption->points_used }} poin</div>
                                    <div class="text-xs font-semibold text-slate-800">{{ $redemption->formattedRupiah() }}</div>
                                </td>
                                <td class="px-3 py-3 align-top">
                                    @php
                                        $badgeClasses = match ($redemption->status) {
                                            \App\Models\PointRedemption::STATUS_COMPLETED,
                                            \App\Models\PointRedemption::STATUS_APPROVED => 'bg-[#7c1d38] text-white',
                                            \App\Models\PointRedemption::STATUS_REJECTED => 'bg-slate-200 text-slate-700',
                                            default => 'bg-[#f8eef1] text-[#7c1d38] ring-1 ring-[#e8cfd7]',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeClasses }}">
                                        {{ strtoupper($redemption->status) }}
                                    </span>
                                    @if ($redemption->processor)
                                        <div class="mt-1 text-[11px] text-slate-500">
                                            Oleh {{ $redemption->processor->name }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3 py-3 align-top text-right">
                                    @if ($redemption->status === \App\Models\PointRedemption::STATUS_PENDING)
                                        <div class="flex flex-col items-end gap-2">
                                            <form method="POST" action="{{ route('admin.redemptions.complete', $redemption) }}" class="m-0">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer rounded-lg bg-[#7c1d38] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#61152b]"
                                                >
                                                    Setujui Pencairan
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.redemptions.reject', $redemption) }}" class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input
                                                    type="text"
                                                    name="admin_notes"
                                                    placeholder="Alasan tolak (opsional)"
                                                    class="w-36 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-800 focus:border-[#7c1d38] focus:outline-none"
                                                >
                                                <button
                                                    type="submit"
                                                    class="cursor-pointer rounded-lg border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-800 transition hover:bg-rose-100"
                                                >
                                                    Tolak &amp; Refund
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">
                                            {{ $redemption->processed_at?->format('d M Y H:i') ?? 'Selesai' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($redemptions->hasPages())
                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-[#ead8dd] pt-4">
                    <span class="text-xs text-slate-500">
                        Halaman {{ $redemptions->currentPage() }} dari {{ $redemptions->lastPage() }}
                    </span>
                    <div class="flex gap-2">
                        @if ($redemptions->onFirstPage())
                            <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-400">
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $redemptions->previousPageUrl() }}" class="rounded-lg border border-[#dcc2ca] px-3 py-1.5 text-xs font-medium text-[#7c1d38] hover:bg-[#f8eef1]">
                                Sebelumnya
                            </a>
                        @endif

                        @if ($redemptions->hasMorePages())
                            <a href="{{ $redemptions->nextPageUrl() }}" class="rounded-lg border border-[#dcc2ca] px-3 py-1.5 text-xs font-medium text-[#7c1d38] hover:bg-[#f8eef1]">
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
