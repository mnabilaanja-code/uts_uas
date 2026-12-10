@extends('layouts.peserta')

@section('title', 'Dashboard Peserta - Sistem Limbah Organik')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Dashboard Peserta
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                    Halo, {{ Auth::user()->name }}
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Setorkan limbah <strong>Botol</strong> atau <strong>Kaleng</strong> Anda dan pantau statistik kontribusi di sini.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('peserta.redemptions.index') }}"
                    class="rounded-lg bg-[#7c1d38] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#61152b]"
                >
                    Tukar Poin
                </a>
                <a
                    href="{{ route('peserta.submissions.index') }}"
                    class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
                >
                    Lihat Semua Riwayat &rarr;
                </a>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Total Setoran</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $chartStats['total'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Setoran Botol</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $chartStats['botol'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-slate-500">Setoran Kaleng</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $chartStats['kaleng'] }}</div>
            </div>
            <div class="rounded-xl border border-[#ead8dd] bg-white p-4">
                <div class="text-xs font-medium text-[#7c1d38]">Saldo Poin</div>
                <div class="mt-1 text-2xl font-bold text-slate-900">{{ Auth::user()->points_balance }}</div>
            </div>
        </div>
    </section>

    <div class="mb-6 grid gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Form Input Setoran Dinamis --}}
        <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-slate-900">Input Setoran Limbah</h2>
                <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38]">
                    Form Dinamis
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-500">
                <strong>Botol</strong> memakai satuan <em>pcs</em>, sedangkan <strong>Kaleng</strong> memakai estimasi berat dalam <em>gram</em>.
            </p>

            <form method="POST" action="{{ route('peserta.submissions.store') }}" id="waste-submission-form" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="waste_type" class="block text-sm font-semibold text-slate-700">Jenis Limbah</label>
                    <select
                        id="waste_type"
                        name="waste_type"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >
                        <option value="">-- Pilih Jenis Limbah --</option>
                        <option value="{{ \App\Models\WasteSubmission::TYPE_BOTOL }}" {{ old('waste_type') === \App\Models\WasteSubmission::TYPE_BOTOL ? 'selected' : '' }}>
                            Botol
                        </option>
                        <option value="{{ \App\Models\WasteSubmission::TYPE_KALENG }}" {{ old('waste_type') === \App\Models\WasteSubmission::TYPE_KALENG ? 'selected' : '' }}>
                            Kaleng
                        </option>
                    </select>
                    @error('waste_type')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div id="botol-input-group" hidden>
                    <label for="quantity" class="block text-sm font-semibold text-slate-700">Jumlah (pcs)</label>
                    <input
                        id="quantity"
                        type="number"
                        name="quantity"
                        min="1"
                        step="1"
                        value="{{ old('quantity') }}"
                        placeholder="Contoh: 12"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                        disabled
                    >
                    @error('quantity')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div id="kaleng-input-group" hidden>
                    <label for="weight_grams" class="block text-sm font-semibold text-slate-700">Estimasi Berat (gram)</label>
                    <input
                        id="weight_grams"
                        type="number"
                        name="weight_grams"
                        min="1"
                        step="1"
                        value="{{ old('weight_grams') }}"
                        placeholder="Contoh: 450"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                        disabled
                    >
                    @error('weight_grams')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold text-slate-700">Catatan (Opsional)</label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="2"
                        placeholder="Contoh: Botol plastik bersih ukuran 600ml"
                        class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-[#7c1d38] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#61152b]"
                >
                    Kirim Setoran
                </button>
            </form>
        </section>

        {{-- Kolom Kanan: Grafik Statistik Setoran --}}
        <div class="lg:col-span-7">
            @include('partials.waste-charts', [
                'botolCount' => $chartStats['botol'],
                'kalengCount' => $chartStats['kaleng'],
                'pendingCount' => $chartStats['pending'],
                'approvedCount' => $chartStats['approved'],
                'rejectedCount' => $chartStats['rejected'],
            ])
        </div>
    </div>

    <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Riwayat Setoran Terbaru</h2>
                <p class="text-xs text-slate-500">5 setoran terakhir milik Anda</p>
            </div>
            <a href="{{ route('peserta.submissions.index') }}" class="rounded-lg border border-[#dcc2ca] bg-[#f8eef1] px-3.5 py-1.5 text-sm font-medium text-[#7c1d38] hover:bg-[#f2dfe5]">
                Lihat Semua Riwayat
            </a>
        </div>

        @if ($submissions->isEmpty())
            <p class="text-sm text-slate-500">Belum ada setoran limbah yang dikirim.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#ead8dd] text-xs uppercase text-slate-500">
                            <th class="px-3 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-3 py-2.5 font-semibold">Jenis</th>
                            <th class="px-3 py-2.5 font-semibold">Jumlah / Berat</th>
                            <th class="px-3 py-2.5 font-semibold">Status</th>
                            <th class="px-3 py-2.5 font-semibold">Poin</th>
                            <th class="px-3 py-2.5 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($submissions as $submission)
                            <tr class="transition hover:bg-[#faf4f6]">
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
        @endif
    </section>

    <script>
        (function () {
            const typeSelect = document.getElementById('waste_type');
            const botolGroup = document.getElementById('botol-input-group');
            const kalengGroup = document.getElementById('kaleng-input-group');
            const quantityInput = document.getElementById('quantity');
            const weightGramsInput = document.getElementById('weight_grams');

            function syncWasteInputs() {
                const selectedType = typeSelect.value;
                const isBotol = selectedType === 'botol';
                const isKaleng = selectedType === 'kaleng';

                botolGroup.hidden = !isBotol;
                quantityInput.disabled = !isBotol;
                quantityInput.required = isBotol;

                kalengGroup.hidden = !isKaleng;
                weightGramsInput.disabled = !isKaleng;
                weightGramsInput.required = isKaleng;
            }

            typeSelect.addEventListener('change', syncWasteInputs);
            syncWasteInputs();
        })();
    </script>
@endsection
