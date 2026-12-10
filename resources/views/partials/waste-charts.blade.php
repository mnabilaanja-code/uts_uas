@php
    $totalWaste = max(0, $botolCount + $kalengCount);
    $botolPct = $totalWaste > 0 ? round(($botolCount / $totalWaste) * 100, 1) : 0;
    $kalengPct = $totalWaste > 0 ? round(100 - $botolPct, 1) : 0;

    $circumference = 2 * pi() * 44; // r = 44 -> ~276.46
    $botolArc = $totalWaste > 0 ? ($botolCount / $totalWaste) * $circumference : 0;
    $kalengArc = $totalWaste > 0 ? ($kalengCount / $totalWaste) * $circumference : 0;

    $totalStatus = max(0, $pendingCount + $approvedCount + $rejectedCount);
    $maxStatusCount = max(1, $pendingCount, $approvedCount, $rejectedCount);
    $statusItems = [
        [
            'label' => 'Pending',
            'count' => $pendingCount,
            'barColor' => 'bg-[#c5899a]',
            'badgeColor' => 'bg-[#f8eef1] text-[#7c1d38] ring-1 ring-[#e8cfd7]',
        ],
        [
            'label' => 'Approved',
            'count' => $approvedCount,
            'barColor' => 'bg-[#7c1d38]',
            'badgeColor' => 'bg-[#7c1d38] text-white',
        ],
        [
            'label' => 'Rejected',
            'count' => $rejectedCount,
            'barColor' => 'bg-slate-400',
            'badgeColor' => 'bg-slate-100 text-slate-700',
        ],
    ];
@endphp

<div class="grid gap-5 md:grid-cols-2" data-chart-section="waste-analytics">
    {{-- Donut Chart: Komposisi Botol vs Kaleng --}}
    <div class="rounded-2xl border border-[#ead8dd] bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Komposisi Jenis Limbah</h3>
                <p class="text-xs text-slate-500">Perbandingan setoran Botol &amp; Kaleng</p>
            </div>
            <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">
                Donut Chart
            </span>
        </div>

        <div class="mt-5 flex flex-col items-center gap-5 sm:flex-row">
            <div class="relative h-36 w-36 shrink-0">
                <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90" role="img" aria-label="Grafik komposisi limbah botol dan kaleng">
                    <circle
                        cx="60"
                        cy="60"
                        r="44"
                        fill="none"
                        stroke="#f6eaee"
                        stroke-width="15"
                    />
                    @if ($totalWaste > 0)
                        <circle
                            cx="60"
                            cy="60"
                            r="44"
                            fill="none"
                            stroke="#7c1d38"
                            stroke-width="15"
                            stroke-dasharray="{{ number_format($botolArc, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                            stroke-dashoffset="0"
                            class="transition-all duration-500"
                        />
                        <circle
                            cx="60"
                            cy="60"
                            r="44"
                            fill="none"
                            stroke="#b96b82"
                            stroke-width="15"
                            stroke-dasharray="{{ number_format($kalengArc, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                            stroke-dashoffset="-{{ number_format($botolArc, 2, '.', '') }}"
                            class="transition-all duration-500"
                        />
                    @endif
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="text-xl font-bold text-slate-900">{{ $totalWaste }}</span>
                    <span class="text-[11px] font-medium text-slate-500">Total Setoran</span>
                </div>
            </div>

            <div class="w-full space-y-2.5 text-xs">
                <div class="flex items-center justify-between rounded-xl border border-[#ead8dd] bg-[#faf4f6] px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#7c1d38]"></span>
                        <span class="font-semibold text-slate-800">Botol</span>
                    </div>
                    <span class="font-semibold text-slate-800">{{ $botolCount }} ({{ $botolPct }}%)</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-[#ead8dd] bg-[#faf4f6] px-3 py-2">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#b96b82]"></span>
                        <span class="font-semibold text-slate-800">Kaleng</span>
                    </div>
                    <span class="font-semibold text-slate-800">{{ $kalengCount }} ({{ $kalengPct }}%)</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bar Chart: Distribusi Status Setoran --}}
    <div class="rounded-2xl border border-[#ead8dd] bg-white p-5 shadow-xs">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Statistik Status Setoran</h3>
                <p class="text-xs text-slate-500">Distribusi Pending, Approved &amp; Rejected</p>
            </div>
            <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">
                Bar Chart
            </span>
        </div>

        <div class="mt-5 space-y-4" role="img" aria-label="Grafik batang status setoran limbah">
            @foreach ($statusItems as $item)
                @php
                    $barWidth = $totalStatus > 0 ? round(($item['count'] / $maxStatusCount) * 100) : 0;
                    $sharePct = $totalStatus > 0 ? round(($item['count'] / $totalStatus) * 100) : 0;
                @endphp
                <div>
                    <div class="mb-1.5 flex items-center justify-between text-xs">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-medium {{ $item['badgeColor'] }}">
                            {{ $item['label'] }}
                        </span>
                        <span class="font-semibold text-slate-600">
                            {{ $item['count'] }} setoran ({{ $sharePct }}%)
                        </span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#f6eaee]">
                        <div
                            class="h-full rounded-full {{ $item['barColor'] }} transition-all duration-500"
                            style="width: {{ $barWidth }}%"
                        ></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
