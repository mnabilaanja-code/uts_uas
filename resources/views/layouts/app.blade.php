<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Limbah Organik (Botol & Kaleng)')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#faf7f8] text-slate-800 antialiased flex flex-col">
    <header class="border-b border-[#ead8dd] bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-base font-bold tracking-tight text-slate-900">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#7c1d38] text-sm font-extrabold text-white">
                    BK
                </span>
                <span>Sistem Limbah Organik</span>
                <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-medium text-[#7c1d38] ring-1 ring-[#e8cfd7]">
                    Botol &amp; Kaleng
                </span>
            </a>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-sm font-medium text-slate-700 hover:bg-[#f8eef1] hover:text-[#7c1d38]">
                        Dashboard
                    </a>
                    <span class="rounded-full bg-[#f8eef1] px-2.5 py-0.5 text-xs font-semibold text-[#7c1d38]">
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-sm font-medium text-slate-600 hover:bg-[#f8eef1] hover:text-[#7c1d38]">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-1.5 text-sm font-medium text-slate-700 hover:bg-[#f8eef1] hover:text-[#7c1d38]">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-[#7c1d38] px-4 py-1.5 text-sm font-semibold text-white hover:bg-[#61152b]">
                        Daftar Peserta
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6">
        @include('partials.flash-messages')

        @yield('content')
    </main>

    <footer class="border-t border-[#ead8dd] bg-white py-4 text-center text-xs text-slate-500">
        Sistem Limbah Organik (Botol &amp; Kaleng) &mdash; Laravel 12 Monolit
    </footer>
</body>
</html>
