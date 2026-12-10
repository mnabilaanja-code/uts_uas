@if (session('success') || session('status'))
    <div
        role="alert"
        data-flash="success"
        class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-xs"
    >
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">
                ✓
            </span>
            <div>
                <p class="font-semibold">Berhasil</p>
                <p class="mt-0.5">{{ session('success') ?? session('status') }}</p>
            </div>
        </div>
        <button
            type="button"
            onclick="this.parentElement.remove()"
            aria-label="Tutup notifikasi"
            class="rounded-md px-2 py-0.5 text-emerald-700 hover:bg-emerald-100"
        >
            &times;
        </button>
    </div>
@endif

@if (session('error'))
    <div
        role="alert"
        data-flash="error"
        class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-xs"
    >
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">
                !
            </span>
            <div>
                <p class="font-semibold">Terjadi Kesalahan</p>
                <p class="mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
        <button
            type="button"
            onclick="this.parentElement.remove()"
            aria-label="Tutup notifikasi"
            class="rounded-md px-2 py-0.5 text-rose-700 hover:bg-rose-100"
        >
            &times;
        </button>
    </div>
@endif

@if ($errors->any())
    <div
        role="alert"
        data-flash="validation-error"
        class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-xs"
    >
        <div class="flex items-start gap-2.5">
            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">
                !
            </span>
            <div>
                <p class="font-semibold">Periksa kembali input Anda</p>
                <ul class="mt-1 list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button
            type="button"
            onclick="this.parentElement.remove()"
            aria-label="Tutup notifikasi"
            class="rounded-md px-2 py-0.5 text-rose-700 hover:bg-rose-100"
        >
            &times;
        </button>
    </div>
@endif
