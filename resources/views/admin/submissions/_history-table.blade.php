@php
    $routeName = $filterRoute ?? 'admin.dashboard';
    $extraQuery = $extraQuery ?? [];
    $statusOptions = [
        'all' => ['label' => 'Semua', 'count' => $counts['all'] ?? null],
        \App\Models\WasteSubmission::STATUS_PENDING => ['label' => 'Pending', 'count' => $counts['pending'] ?? null],
        \App\Models\WasteSubmission::STATUS_APPROVED => ['label' => 'Approved', 'count' => $counts['approved'] ?? null],
        \App\Models\WasteSubmission::STATUS_REJECTED => ['label' => 'Rejected', 'count' => $counts['rejected'] ?? null],
    ];
@endphp

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="text-lg font-bold text-slate-900">{{ $heading ?? 'Riwayat Setoran Limbah' }}</h2>
        <p class="text-xs text-slate-500">{{ $subheading ?? 'Filter setoran peserta berdasarkan status verifikasi' }}</p>
    </div>

    <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter status setoran">
        @foreach ($statusOptions as $statusKey => $meta)
            @php
                $targetStatus = $statusKey === 'all' ? null : $statusKey;
                $isActive = $selectedStatus === $targetStatus;
                $query = array_filter(array_merge($extraQuery, ['status' => $targetStatus]), fn ($v) => $v !== null);
            @endphp
            <a
                href="{{ route($routeName, $query) }}"
                class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $isActive ? 'bg-[#7c1d38] text-white' : 'border border-[#ead8dd] bg-[#faf4f6] text-slate-700 hover:bg-[#f2dfe5]' }}"
            >
                {{ $meta['label'] }}@if ($meta['count'] !== null) ({{ $meta['count'] }})@endif
            </a>
        @endforeach
    </div>
</div>

@if ($submissions->isEmpty())
    <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-6 text-center text-sm text-slate-600">
        Tidak ada setoran dengan status {{ $selectedStatus ? strtoupper($selectedStatus) : 'tersebut' }}.
    </div>
@else
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                    <th class="px-3 py-2.5 font-semibold">Peserta</th>
                    <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                    <th class="px-3 py-2.5 font-semibold">Jenis</th>
                    <th class="px-3 py-2.5 font-semibold">Jumlah / Berat</th>
                    <th class="px-3 py-2.5 font-semibold">Grade</th>
                    <th class="px-3 py-2.5 font-semibold">Poin</th>
                    <th class="px-3 py-2.5 font-semibold">Status</th>
                    <th class="px-3 py-2.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($submissions as $submission)
                    <tr class="transition hover:bg-[#faf4f6]">
                        <td class="px-3 py-2.5">
                            <div class="font-medium text-slate-900">{{ $submission->user?->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $submission->user?->email ?? '' }}</div>
                        </td>
                        <td class="px-3 py-2.5 text-slate-600">{{ $submission->created_at->format('d M Y H:i') }}</td>
                        <td class="px-3 py-2.5 font-medium text-[#7c1d38]">{{ ucfirst($submission->waste_type) }}</td>
                        <td class="px-3 py-2.5 text-slate-700">{{ $submission->formattedActualMeasurement() }}</td>
                        <td class="px-3 py-2.5">
                            @if ($submission->grade)
                                <span class="inline-flex rounded-full bg-[#7c1d38] px-2 py-0.5 text-xs font-semibold text-white">
                                    {{ $submission->grade }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 font-medium text-slate-900">{{ $submission->points_earned }}</td>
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
                        <td class="px-3 py-2.5 text-right">
                            <a href="{{ route('admin.submissions.show', $submission) }}" class="text-xs font-semibold text-[#7c1d38] hover:underline">
                                Detail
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
