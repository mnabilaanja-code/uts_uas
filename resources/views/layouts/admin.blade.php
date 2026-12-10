<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin - Sistem Limbah Organik (Botol & Kaleng)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#faf7f8] text-slate-800 antialiased flex flex-col">
    <header class="border-b border-[#5b1428] bg-[#3b0a18] text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-base font-bold tracking-tight text-white">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#7c1d38] text-sm font-extrabold text-white ring-1 ring-white/20">
                        SL
                    </span>
                    <span>Sistem Limbah Organik</span>
                </a>
                <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-xs font-medium text-[#f2cfd9] ring-1 ring-white/15">
                    Panel Admin
                </span>
            </div>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#7c1d38] text-white' : 'text-[#ebd4db] hover:bg-[#521124] hover:text-white' }}"
                >
                    Dashboard Admin
                </a>
                <a
                    href="{{ route('admin.submissions.pending') }}"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('admin.submissions.pending') || request()->routeIs('admin.submissions.show') ? 'bg-[#7c1d38] text-white' : 'text-[#ebd4db] hover:bg-[#521124] hover:text-white' }}"
                >
                    Setoran Pending
                </a>
                <a
                    href="{{ route('admin.submissions.history') }}"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('admin.submissions.history') ? 'bg-[#7c1d38] text-white' : 'text-[#ebd4db] hover:bg-[#521124] hover:text-white' }}"
                >
                    Riwayat Setoran
                </a>
                <a
                    href="{{ route('admin.redemptions.index') }}"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium transition {{ request()->routeIs('admin.redemptions.*') ? 'bg-[#7c1d38] text-white' : 'text-[#ebd4db] hover:bg-[#521124] hover:text-white' }}"
                >
                    Penukaran Poin
                </a>

                <span class="hidden rounded-full bg-[#521124] px-3 py-1 text-xs font-medium text-[#f2cfd9] sm:inline">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg border border-[#6e1c34] bg-[#521124] px-3 py-1.5 text-sm font-medium text-[#f5dce3] transition hover:bg-[#7c1d38] hover:text-white"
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
        Panel Admin &mdash; Sistem Limbah Organik (Botol &amp; Kaleng)
    </footer>
</body>
</html>
