@extends('layouts.admin')

@section('title', 'Setoran Masuk (Pending) - Panel Admin')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Verifikasi &amp; Grading Admin
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Daftar Setoran Masuk (Pending)</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Menampilkan seluruh setoran limbah <strong>Botol &amp; Kaleng</strong> berstatus pending yang menunggu verifikasi admin.
                </p>
            </div>
            <a
                href="{{ route('admin.dashboard') }}"
                class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
            >
                &larr; Kembali ke Dashboard
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Total Pending</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['total_pending'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Pending Botol</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['botol_pending'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Pending Kaleng</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $summary['kaleng_pending'] }}</div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">Antrean Setoran Pending</h2>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('admin.submissions.pending') }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedType === null ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Semua ({{ $summary['total_pending'] }})
                </a>
                <a
                    href="{{ route('admin.submissions.pending', ['waste_type' => \App\Models\WasteSubmission::TYPE_BOTOL]) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedType === \App\Models\WasteSubmission::TYPE_BOTOL ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Botol ({{ $summary['botol_pending'] }})
                </a>
                <a
                    href="{{ route('admin.submissions.pending', ['waste_type' => \App\Models\WasteSubmission::TYPE_KALENG]) }}"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $selectedType === \App\Models\WasteSubmission::TYPE_KALENG ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
                >
                    Kaleng ({{ $summary['kaleng_pending'] }})
                </a>
            </div>
        </div>

        @if ($submissions->isEmpty())
            <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-6 text-center text-sm text-slate-600">
                Tidak ada setoran berstatus <strong>pending</strong> saat ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                            <th class="px-3 py-2.5 font-semibold">#</th>
                            <th class="px-3 py-2.5 font-semibold">Tanggal Masuk</th>
                            <th class="px-3 py-2.5 font-semibold">Peserta</th>
                            <th class="px-3 py-2.5 font-semibold">Jenis Limbah</th>
                            <th class="px-3 py-2.5 font-semibold">Jumlah / Berat</th>
                            <th class="px-3 py-2.5 font-semibold">Grade</th>
                            <th class="px-3 py-2.5 font-semibold">Catatan</th>
                            <th class="px-3 py-2.5 font-semibold">Status</th>
                            <th class="px-3 py-2.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($submissions as $index => $submission)
                            <tr class="transition hover:bg-[#faf4f6]">
                                <td class="px-3 py-2.5 text-slate-500">{{ ($submissions->firstItem() ?? 1) + $index }}</td>
                                <td class="px-3 py-2.5 text-slate-600">{{ $submission->created_at->format('d M Y H:i') }}</td>
                                <td class="px-3 py-2.5">
                                    <div class="font-medium text-slate-900">{{ $submission->user?->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $submission->user?->email ?? '' }}</div>
                                </td>
                                <td class="px-3 py-2.5 font-medium text-[#7c1d38]">{{ ucfirst($submission->waste_type) }}</td>
                                <td class="px-3 py-2.5 font-medium text-slate-800">{{ $submission->formattedActualMeasurement() }}</td>
                                <td class="px-3 py-2.5">
                                    @if ($submission->grade)
                                        <span class="inline-flex rounded-full bg-[#7c1d38] px-2.5 py-0.5 text-xs font-semibold text-white">
                                            Grade {{ $submission->grade }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">Belum dinilai</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-slate-600">{{ $submission->notes ?: '-' }}</td>
                                <td class="px-3 py-2.5">
                                    <span class="inline-flex rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                                        {{ strtoupper($submission->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 text-right">
                                    <a
                                        href="{{ route('admin.submissions.show', $submission) }}"
                                        class="inline-flex rounded-lg border border-[#dcc2ca] bg-white px-3 py-1.5 text-xs font-semibold text-[#7c1d38] transition hover:bg-[#7c1d38] hover:text-white"
                                    >
                                        Detail / Nilai
                                    </a>
                                </td>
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
