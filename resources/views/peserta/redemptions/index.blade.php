@extends('layouts.peserta')

@section('title', 'Penukaran Poin - Portal Peserta')

@section('content')
    @php
        $availablePoints = $user->points_balance;
        $availableRupiah = \App\Models\PointRedemption::convertPointsToRupiah($availablePoints);
    @endphp

    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Penukaran Poin ke Rupiah
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Tukar Poin Saya</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Nilai tukar: <strong>10 poin = Rp 1.000</strong> (minimal 10 poin dan kelipatan 10). Saldo langsung terpotong saat pengajuan dikirim.
                </p>
            </div>
            <a
                href="{{ route('peserta.dashboard') }}"
                class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
            >
                &larr; Kembali ke Dashboard
            </a>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Saldo Poin Tersedia</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $availablePoints }} poin</div>
                <div class="mt-1 text-xs text-slate-500">Setara Rp {{ number_format($availableRupiah, 0, ',', '.') }}</div>
            </div>
            <div class="rounded-xl border border-[#7c1d38]/30 bg-[#faf1f4] p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Total Hasil Penukaran (Di-ACC Admin)</div>
                <div class="mt-1 text-2xl font-bold text-[#7c1d38]">
                    Rp {{ number_format($redemptionSummary['accepted_rupiah'], 0, ',', '.') }}
                </div>
                <div class="mt-1 text-xs text-slate-600">
                    {{ $redemptionSummary['accepted_points'] }} poin &bull; {{ $redemptionSummary['accepted_count'] }} pengajuan disetujui
                </div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Menunggu Verifikasi Admin</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $redemptionSummary['pending_count'] }} pengajuan</div>
                <div class="mt-1 text-xs text-slate-500">Berstatus pending</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Aturan Penukaran</div>
                <div class="mt-1 text-sm font-semibold text-slate-800">Minimal 10 poin &bull; Kelipatan 10</div>
                <div class="mt-1 text-xs text-slate-500">10 poin = Rp 1.000</div>
            </div>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Form Penukaran Poin --}}
        <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs lg:col-span-5">
            <h2 class="text-lg font-bold text-slate-900">Ajukan Penukaran Poin</h2>
            <p class="mt-1 text-xs text-slate-500">
                Masukkan jumlah poin (kelipatan 10) untuk melihat nominal Rupiah secara otomatis.
            </p>

            <form method="POST" action="{{ route('peserta.redemptions.store') }}" id="redemption-form" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="reward_name" class="block text-sm font-semibold text-slate-700">Metode Pencairan</label>
                    <select
                        id="reward_name"
                        name="reward_name"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                        @php
                            $methods = ['Saldo E-Wallet (Dana/OVO/GoPay)', 'Transfer Bank', 'Tunai Bank Sampah'];
                            $selectedMethod = old('reward_name', $methods[0]);
                        @endphp
                        @foreach ($methods as $method)
                            <option value="{{ $method }}" {{ $selectedMethod === $method ? 'selected' : '' }}>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                    @error('reward_name')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="points_used" class="block text-sm font-semibold text-slate-700">Jumlah Poin Ditukar</label>
                    <input
                        id="points_used"
                        type="number"
                        name="points_used"
                        min="10"
                        step="10"
                        value="{{ old('points_used', 10) }}"
                        required
                        placeholder="Contoh: 20"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                    @error('points_used')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-slate-600">Kalkulasi Otomatis ke Rupiah</span>
                        <span class="rounded-full bg-[#f8eef1] px-2 py-0.5 text-[11px] font-medium text-[#7c1d38]">
                            10 poin = Rp 1.000
                        </span>
                    </div>
                    <div id="rupiah-preview" class="mt-1.5 text-2xl font-bold text-[#7c1d38]">
                        Rp 1.000
                    </div>
                    <p id="points-hint" class="mt-1 text-xs text-slate-500">
                        Sisa saldo setelah penukaran: {{ max(0, $availablePoints - (int) old('points_used', 10)) }} poin
                    </p>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold text-slate-700">Detail Tujuan / Catatan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Contoh: Dana 081234567890 a.n. Peserta"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    @if ($availablePoints < 10) disabled @endif
                    class="w-full cursor-pointer rounded-lg px-5 py-2.5 text-sm font-semibold text-white transition {{ $availablePoints < 10 ? 'cursor-not-allowed bg-slate-300' : 'bg-[#7c1d38] hover:bg-[#61152b]' }}"
                >
                    Ajukan Penukaran Poin
                </button>

                @if ($availablePoints < 10)
                    <p class="text-xs text-slate-500">
                        Saldo poin Anda kurang dari 10 poin. Kumpulkan poin dari setoran Botol &amp; Kaleng terlebih dahulu.
                    </p>
                @endif
            </form>
        </section>

        {{-- Riwayat Penukaran Poin --}}
        <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs lg:col-span-7">
            <h2 class="mb-4 text-lg font-bold text-slate-900">Riwayat Penukaran Poin Saya</h2>

            @if ($redemptions->isEmpty())
                <p class="text-sm text-slate-500">Belum ada pengajuan penukaran poin.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                                <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                                <th class="px-3 py-2.5 font-semibold">Metode</th>
                                <th class="px-3 py-2.5 font-semibold">Poin</th>
                                <th class="px-3 py-2.5 font-semibold">Nominal</th>
                                <th class="px-3 py-2.5 font-semibold">Status</th>
                                <th class="px-3 py-2.5 font-semibold">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($redemptions as $redemption)
                                <tr class="transition hover:bg-[#faf4f6]">
                                    <td class="px-3 py-2.5 text-slate-600">{{ $redemption->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-3 py-2.5 font-medium text-slate-900">{{ $redemption->reward_name }}</td>
                                    <td class="px-3 py-2.5 font-semibold text-[#7c1d38]">{{ $redemption->points_used }} poin</td>
                                    <td class="px-3 py-2.5 font-semibold text-slate-900">{{ $redemption->formattedRupiah() }}</td>
                                    <td class="px-3 py-2.5">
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
                                    </td>
                                    <td class="px-3 py-2.5 text-slate-600">
                                        <div>{{ $redemption->notes ?: '-' }}</div>
                                        @if ($redemption->admin_notes)
                                            <div class="mt-0.5 text-xs text-[#7c1d38]">Admin: {{ $redemption->admin_notes }}</div>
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
    </div>

    <script>
        (function () {
            const availablePoints = {{ $availablePoints }};
            const pointsInput = document.getElementById('points_used');
            const previewEl = document.getElementById('rupiah-preview');
            const hintEl = document.getElementById('points-hint');

            function formatRupiah(amount) {
                return 'Rp ' + amount.toLocaleString('id-ID');
            }

            function updateRupiahPreview() {
                const raw = parseInt(pointsInput.value || '0', 10);

                if (Number.isNaN(raw) || raw < 10) {
                    previewEl.textContent = 'Rp 0';
                    hintEl.textContent = 'Minimal penukaran adalah 10 poin (kelipatan 10).';
                    return;
                }

                if (raw % 10 !== 0) {
                    const approx = Math.floor(raw / 10) * 1000;
                    previewEl.textContent = formatRupiah(approx);
                    hintEl.textContent = 'Poin harus kelipatan 10 (misal 10, 20, 30).';
                    return;
                }

                const rupiah = (raw / 10) * 1000;
                previewEl.textContent = formatRupiah(rupiah);

                if (raw > availablePoints) {
                    hintEl.textContent = 'Poin melebihi saldo Anda (' + availablePoints + ' poin).';
                } else {
                    hintEl.textContent = 'Sisa saldo setelah penukaran: ' + (availablePoints - raw) + ' poin';
                }
            }

            pointsInput.addEventListener('input', updateRupiahPreview);
            updateRupiahPreview();
        })();
    </script>
@endsection
