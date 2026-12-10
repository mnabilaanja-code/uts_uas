@extends('layouts.admin')

@section('title', 'Detail & Grading Setoran #' . $submission->id . ' - Panel Admin')

@section('content')
    <section class="mb-6 rounded-2xl border border-[#ead8dd] bg-gradient-to-r from-[#faf1f4] via-white to-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center rounded-full bg-[#f8eef1] px-3 py-1 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Detail Setoran #{{ $submission->id }}
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">
                    Pemeriksaan &amp; Verifikasi Setoran ({{ ucfirst($submission->waste_type) }})
                </h1>
                <p class="mt-1 text-sm text-slate-600">
                    Periksa setoran dari <strong>{{ $submission->user?->name ?? '-' }}</strong>, tentukan Grade (A, B, C, atau D),
                    sesuaikan jumlah/berat aktual, lalu setujui atau tolak setoran.
                </p>
            </div>
            <a
                href="{{ route('admin.submissions.pending') }}"
                class="rounded-lg border border-[#dcc2ca] bg-white px-4 py-2 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
            >
                &larr; Kembali ke Antrean Pending
            </a>
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Informasi Setoran Peserta --}}
        <section class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs lg:col-span-5">
            <h2 class="text-lg font-bold text-slate-900">Informasi Setoran</h2>
            <p class="mt-1 text-xs text-slate-500">Data awal yang dikirimkan oleh peserta</p>

            <dl class="mt-5 divide-y divide-slate-100 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Peserta</dt>
                    <dd class="text-right font-semibold text-slate-900">
                        {{ $submission->user?->name ?? '-' }}
                        <div class="text-xs font-normal text-slate-500">{{ $submission->user?->email ?? '' }}</div>
                        <div class="text-xs font-medium text-[#7c1d38]">Saldo Poin: {{ $submission->user?->points_balance ?? 0 }}</div>
                    </dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Tanggal Masuk</dt>
                    <dd class="font-medium text-slate-800">{{ $submission->created_at->format('d M Y H:i') }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Jenis Limbah</dt>
                    <dd class="font-semibold text-[#7c1d38]">{{ ucfirst($submission->waste_type) }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Input Awal Peserta</dt>
                    <dd class="font-semibold text-slate-900">{{ $submission->formattedMeasurement() }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Data Aktual Admin</dt>
                    <dd class="font-semibold text-[#7c1d38]">
                        @if ($submission->actual_quantity !== null || $submission->actual_weight_grams !== null)
                            {{ $submission->formattedActualMeasurement() }}
                        @else
                            <span class="font-normal text-slate-400">Belum disesuaikan</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Grade Saat Ini</dt>
                    <dd>
                        @if ($submission->grade)
                            <span class="inline-flex rounded-full bg-[#7c1d38] px-2.5 py-0.5 text-xs font-semibold text-white">
                                Grade {{ $submission->grade }}
                            </span>
                        @else
                            <span class="text-xs text-slate-400">Belum ditentukan</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        <span class="inline-flex rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                            {{ strtoupper($submission->status) }}
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Poin Diterima</dt>
                    <dd class="font-bold text-slate-900">{{ $submission->points_earned }} poin</dd>
                </div>
                @if ($submission->verifier)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Diverifikasi Oleh</dt>
                        <dd class="text-right text-slate-800">
                            <div class="font-medium">{{ $submission->verifier->name }}</div>
                            <div class="text-xs text-slate-500">{{ $submission->verified_at?->format('d M Y H:i') }}</div>
                        </dd>
                    </div>
                @endif
                <div class="py-3">
                    <dt class="text-slate-500">Catatan Peserta</dt>
                    <dd class="mt-1 rounded-lg bg-[#faf4f6] p-3 text-slate-700">
                        {{ $submission->notes ?: 'Tidak ada catatan dari peserta.' }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Form Penentuan Grade, Data Aktual & Verifikasi --}}
        <section class="space-y-6 lg:col-span-7">
            <div class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
                <h2 class="text-lg font-bold text-slate-900">Form Grading &amp; Penyesuaian Aktual</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Aturan poin: <strong>Botol = {{ \App\Services\PointCalculatorService::BOTOL_POINTS_PER_PCS }} poin/pcs</strong>,
                    <strong>Kaleng = {{ \App\Services\PointCalculatorService::KALENG_POINTS_PER_500_GRAM }} poin/500 gram</strong>,
                    dikalikan pengali Grade (A: 100%, B: 80%, C: 60%, D: 40%).
                </p>

                @php
                    $isDisabled = $submission->status !== \App\Models\WasteSubmission::STATUS_PENDING;
                    $selectedGrade = old('grade', $submission->grade);
                    $gradeDescriptions = [
                        'A' => '100% Poin • Sangat Bersih',
                        'B' => '80% Poin • Bersih',
                        'C' => '60% Poin • Cukup',
                        'D' => '40% Poin • Kotor/Rusak',
                    ];
                @endphp

                <form method="POST" action="{{ route('admin.submissions.grade', $submission) }}" id="grading-form" class="mt-5 space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-semibold text-slate-700">Pilih Grade (A, B, C, atau D)</label>
                        <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach (\App\Models\WasteSubmission::GRADES as $gradeOption)
                                <label
                                    class="flex cursor-pointer flex-col rounded-xl border p-3 text-left transition {{ $selectedGrade === $gradeOption ? 'border-[#7c1d38] bg-[#f8eef1] ring-1 ring-[#7c1d38]' : 'border-slate-200 bg-white hover:border-[#dcc2ca] hover:bg-[#faf4f6]' }}"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="text-base font-bold text-[#7c1d38]">Grade {{ $gradeOption }}</span>
                                        <input
                                            type="radio"
                                            name="grade"
                                            value="{{ $gradeOption }}"
                                            {{ $selectedGrade === $gradeOption ? 'checked' : '' }}
                                            {{ $isDisabled ? 'disabled' : '' }}
                                            required
                                            class="text-[#7c1d38] focus:ring-[#7c1d38]"
                                        >
                                    </div>
                                    <span class="mt-1 text-[11px] text-slate-500">{{ $gradeDescriptions[$gradeOption] }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('grade')
                            <p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($submission->waste_type === \App\Models\WasteSubmission::TYPE_BOTOL)
                        <div>
                            <label for="actual_quantity" class="block text-sm font-semibold text-slate-700">
                                Jumlah Botol Aktual (pcs)
                            </label>
                            <input
                                id="actual_quantity"
                                type="number"
                                name="actual_quantity"
                                min="1"
                                step="1"
                                required
                                {{ $isDisabled ? 'disabled' : '' }}
                                value="{{ old('actual_quantity', $submission->actual_quantity ?? $submission->quantity) }}"
                                class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                            >
                            <p class="mt-1 text-xs text-slate-500">
                                Estimasi awal peserta: <strong>{{ $submission->quantity ?? 0 }} pcs</strong>.
                            </p>
                            @error('actual_quantity')
                                <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <div>
                            <label for="actual_weight_grams" class="block text-sm font-semibold text-slate-700">
                                Berat Kaleng Aktual (gram)
                            </label>
                            <input
                                id="actual_weight_grams"
                                type="number"
                                name="actual_weight_grams"
                                min="1"
                                step="1"
                                required
                                {{ $isDisabled ? 'disabled' : '' }}
                                value="{{ old('actual_weight_grams', $submission->actual_weight_grams ?? $submission->weight_grams) }}"
                                class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                            >
                            <p class="mt-1 text-xs text-slate-500">
                                Estimasi awal peserta: <strong>{{ $submission->weight_grams ?? 0 }} gram</strong>.
                            </p>
                            @error('actual_weight_grams')
                                <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div>
                        <label for="admin_notes" class="block text-sm font-semibold text-slate-700">Catatan Pemeriksaan Admin (Opsional)</label>
                        <textarea
                            id="admin_notes"
                            name="admin_notes"
                            rows="2"
                            {{ $isDisabled ? 'disabled' : '' }}
                            placeholder="Catatan hasil penimbangan/penghitungan ulang atau kondisi limbah"
                            class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                        >{{ old('admin_notes', $submission->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (! $isDisabled)
                        <button
                            type="submit"
                            class="cursor-pointer rounded-lg border border-[#7c1d38] bg-white px-5 py-2.5 text-sm font-semibold text-[#7c1d38] transition hover:bg-[#f8eef1]"
                        >
                            Simpan Grade &amp; Data Aktual
                        </button>
                    @endif
                </form>
            </div>

            {{-- Panel Keputusan Verifikasi & Estimasi Poin --}}
            <div class="rounded-2xl border border-[#ead8dd] bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Keputusan Verifikasi &amp; Kalkulasi Poin</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Menyetujui setoran akan menghitung poin otomatis dan menambahkannya ke saldo peserta dalam transaksi atomik.
                        </p>
                    </div>
                    <div class="rounded-xl border border-[#ead8dd] bg-[#faf4f6] px-4 py-2.5 text-right">
                        <div class="text-[11px] font-medium text-slate-500">Estimasi Poin Otomatis</div>
                        <div class="text-xl font-bold text-[#7c1d38]" id="estimated-points-preview">
                            {{ $estimatedPoints !== null ? $estimatedPoints . ' poin' : '-' }}
                        </div>
                    </div>
                </div>

                @if (! $isDisabled)
                    <div class="mt-5 space-y-4 border-t border-[#ead8dd] pt-5">
                        <form method="POST" action="{{ route('admin.submissions.approve', $submission) }}" class="m-0">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                @if ($submission->grade === null) disabled @endif
                                class="cursor-pointer rounded-lg px-5 py-2.5 text-sm font-semibold text-white transition {{ $submission->grade === null ? 'cursor-not-allowed bg-slate-300' : 'bg-[#7c1d38] hover:bg-[#61152b]' }}"
                            >
                                Setujui (Approve) &amp; Tambah Poin
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.submissions.reject', $submission) }}" class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                            @csrf
                            @method('PATCH')
                            <input
                                type="text"
                                name="admin_notes"
                                value="{{ old('admin_notes') }}"
                                placeholder="Alasan penolakan (opsional)"
                                class="min-w-[220px] flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#7c1d38] focus:ring-2 focus:ring-[#f4dbe2] focus:outline-none"
                            >
                            <button
                                type="submit"
                                class="cursor-pointer rounded-lg border border-rose-300 bg-rose-50 px-5 py-2 text-sm font-semibold text-rose-800 transition hover:bg-rose-100"
                            >
                                Tolak (Reject)
                            </button>
                        </form>
                    </div>

                    @if ($submission->grade === null)
                        <p class="mt-3 text-xs text-slate-500">
                            Simpan Grade (A, B, C, atau D) dan data aktual terlebih dahulu agar tombol <strong>Setujui (Approve)</strong> aktif.
                        </p>
                    @endif
                @else
                    <p class="mt-4 rounded-lg bg-[#faf4f6] px-4 py-3 text-xs font-medium text-slate-600">
                        Setoran ini sudah berstatus <strong>{{ strtoupper($submission->status) }}</strong> sehingga tidak dapat diverifikasi ulang.
                    </p>
                @endif
            </div>
        </section>
    </div>

    <script>
        (function () {
            const wasteType = @json($submission->waste_type);
            const previewEl = document.getElementById('estimated-points-preview');
            const gradeRadios = document.querySelectorAll('input[name="grade"]');
            const amountInput = document.getElementById(wasteType === 'botol' ? 'actual_quantity' : 'actual_weight_grams');
            const multipliers = { A: 1.0, B: 0.8, C: 0.6, D: 0.4 };

            function updatePreview() {
                if (!previewEl || !amountInput) return;
                const checked = document.querySelector('input[name="grade"]:checked');
                const amount = parseInt(amountInput.value || '0', 10);
                if (!checked || !multipliers[checked.value] || amount <= 0) {
                    previewEl.textContent = '-';
                    return;
                }
                const base = wasteType === 'botol' ? amount * 10 : (amount / 500) * 50;
                const total = Math.round(base * multipliers[checked.value]);
                previewEl.textContent = total + ' poin';
            }

            gradeRadios.forEach((radio) => radio.addEventListener('change', updatePreview));
            if (amountInput) {
                amountInput.addEventListener('input', updatePreview);
            }
            updatePreview();
        })();
    </script>
@endsection
