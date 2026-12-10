@extends('layouts.admin')

@section('title', 'Riwayat Setoran Limbah - Panel Admin')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Riwayat &amp; Filter Setoran
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Riwayat Setoran Admin</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Telusuri seluruh setoran limbah peserta dan saring berdasarkan status (pending, approved, rejected) atau jenis limbah.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('admin.submissions.pending') }}"
                    class="rounded-lg bg-[#7c1d38] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#61152b]"
                >
                    Antrean Pending ({{ $counts['pending'] }})
                </a>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
                >
                    &larr; Dashboard
                </a>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-[#ead8dd] pt-4">
            <span class="text-xs font-semibold text-slate-500">Jenis Limbah:</span>
            <a
                href="{{ route('admin.submissions.history', array_filter(['status' => $selectedStatus])) }}"
                class="rounded-lg px-3 py-1 text-xs font-semibold transition {{ $selectedType === null ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-white text-slate-700 hover:bg-[#f8eef1]' }}"
            >
                Semua Jenis
            </a>
            <a
                href="{{ route('admin.submissions.history', array_filter(['status' => $selectedStatus, 'waste_type' => \App\Models\WasteSubmission::TYPE_BOTOL])) }}"
                class="rounded-lg px-3 py-1 text-xs font-semibold transition {{ $selectedType === \App\Models\WasteSubmission::TYPE_BOTOL ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-white text-slate-700 hover:bg-[#f8eef1]' }}"
            >
                Botol
            </a>
            <a
                href="{{ route('admin.submissions.history', array_filter(['status' => $selectedStatus, 'waste_type' => \App\Models\WasteSubmission::TYPE_KALENG])) }}"
                class="rounded-lg px-3 py-1 text-xs font-semibold transition {{ $selectedType === \App\Models\WasteSubmission::TYPE_KALENG ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-white text-slate-700 hover:bg-[#f8eef1]' }}"
            >
                Kaleng
            </a>
        </div>
    </section>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        @include('admin.submissions._history-table', [
            'submissions' => $submissions,
            'selectedStatus' => $selectedStatus,
            'counts' => $counts,
            'filterRoute' => 'admin.submissions.history',
            'extraQuery' => ['waste_type' => $selectedType],
            'heading' => 'Tabel Riwayat Setoran',
            'subheading' => 'Klik status di sebelah kanan untuk memfilter data',
        ])
    </section>
@endsection
