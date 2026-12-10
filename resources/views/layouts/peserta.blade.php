<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Peserta - Sistem Limbah Organik (Botol & Kaleng)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#faf7f8] text-slate-800 antialiased flex flex-col">
    <header class="sticky top-0 z-20 border-b border-[#ead8dd] bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('peserta.dashboard') }}" class="flex items-center gap-2.5 text-base font-bold tracking-tight text-slate-900">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#7c1d38] text-sm font-extrabold text-white">
                        BK
                    </span>
                    <span>Sistem Limbah Organik</span>
                </a>
                <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Portal Peserta
                </span>
            </div>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('peserta.dashboard') }}"
                    class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('peserta.dashboard') ? 'bg-[#7c1d38] text-white' : 'text-slate-600 hover:bg-[#f8eef1] hover:text-[#7c1d38]' }}"
                >
                    Input Setoran
                </a>
                <a
                    href="{{ route('peserta.submissions.index') }}"
                    class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('peserta.submissions.*') ? 'bg-[#7c1d38] text-white' : 'text-slate-600 hover:bg-[#f8eef1] hover:text-[#7c1d38]' }}"
                >
                    Riwayat Setoran
                </a>
                <a
                    href="{{ route('peserta.redemptions.index') }}"
                    class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('peserta.redemptions.*') ? 'bg-[#7c1d38] text-white' : 'text-slate-600 hover:bg-[#f8eef1] hover:text-[#7c1d38]' }}"
                >
                    Tukar Poin
                </a>

                <span class="hidden rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600 sm:inline">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-sm font-medium text-slate-600 transition hover:border-[#d9b8c2] hover:bg-[#f8eef1] hover:text-[#7c1d38]"
                    >
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
        @include('partials.flash-messages')

        @yield('content')
    </main>

    <footer class="border-t border-[#ead8dd] bg-white py-4 text-center text-xs text-slate-500">
        Portal Peserta &mdash; Sistem Limbah Organik (Botol &amp; Kaleng)
    </footer>
</body>
</html>
