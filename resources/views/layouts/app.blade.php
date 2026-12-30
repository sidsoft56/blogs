<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Blog') — {{ config('app.name', 'Laravel') }}</title>

    <script>
        (function () {
            try {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden bg-slate-50 font-sans text-slate-800 antialiased transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-fuchsia-400/30 blur-3xl dark:bg-fuchsia-600/20"></div>
        <div class="absolute right-[-6rem] top-24 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl dark:bg-cyan-500/15"></div>
        <div class="absolute bottom-[-8rem] left-1/3 h-80 w-80 rounded-full bg-amber-300/25 blur-3xl dark:bg-amber-500/10"></div>
        <div class="absolute bottom-1/4 right-1/4 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl dark:bg-violet-600/15"></div>
    </div>

    <header class="sticky top-0 z-40 border-b border-white/60 bg-white/80 backdrop-blur-xl transition-colors dark:border-slate-800/80 dark:bg-slate-950/80">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('blog.index') }}" class="group flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-fuchsia-500 via-violet-500 to-cyan-400 text-lg font-black text-white shadow-lg shadow-violet-500/30 transition-transform duration-200 group-hover:scale-105 group-hover:rotate-3">
                    B
                </span>
                <span>
                    <span class="block text-lg font-extrabold leading-none tracking-tight text-slate-900 dark:text-white">
                        {{ config('app.name', 'Blog') }}
                    </span>
                    <span class="mt-0.5 block text-[11px] font-medium tracking-wide text-slate-500 dark:text-slate-400">
                        {{ __('ui.brand.tagline') }}
                    </span>
                </span>
            </a>

            <div class="flex items-center gap-2 md:order-2">
                <div class="flex items-center rounded-xl border border-slate-200/80 bg-white/70 p-1 text-xs font-bold dark:border-slate-700/80 dark:bg-slate-900/70" aria-label="{{ __('ui.nav.language') }}">
                    <a href="{{ route('language.switch', 'en') }}" class="rounded-lg px-2.5 py-1.5 transition {{ app()->getLocale() === 'en' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-sm' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">EN</a>
                    <a href="{{ route('language.switch', 'hi') }}" class="rounded-lg px-2.5 py-1.5 transition {{ app()->getLocale() === 'hi' ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-sm' : 'text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">हिं</a>
                </div>

                <button type="button" data-theme-toggle aria-label="{{ __('ui.theme.toggle') }}" title="{{ __('ui.theme.toggle') }}" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200/80 bg-white/70 text-slate-600 transition hover:border-violet-300 hover:text-violet-600 dark:border-slate-700/80 dark:bg-slate-900/70 dark:text-slate-300 dark:hover:border-violet-500/60 dark:hover:text-violet-300">
                    <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364-6.364-1.061 1.061M6.697 17.303l-1.061 1.061m12.728 0-1.061-1.061M6.697 6.697 5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>

                <button type="button" data-mobile-toggle aria-label="Menu" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200/80 bg-white/70 text-slate-600 md:hidden dark:border-slate-700/80 dark:bg-slate-900/70 dark:text-slate-300">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>

            <nav data-mobile-menu class="hidden w-full flex-col gap-1 border-t border-slate-200/70 pt-3 text-sm font-medium dark:border-slate-800 md:order-1 md:flex md:w-auto md:flex-row md:items-center md:border-0 md:pt-0">
                <a href="{{ route('blog.index') }}" class="rounded-xl px-3 py-2 transition {{ request()->routeIs('blog.index') ? 'bg-violet-50 text-violet-700 dark:bg-violet-500/10 dark:text-violet-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    {{ __('ui.nav.home') }}
                </a>
                <a href="{{ route('contact.show') }}" class="rounded-xl px-3 py-2 transition {{ request()->routeIs('contact.*') ? 'bg-violet-50 text-violet-700 dark:bg-violet-500/10 dark:text-violet-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    {{ __('ui.nav.contact') }}
                </a>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2 transition {{ request()->routeIs('admin.*') ? 'bg-violet-50 text-violet-700 dark:bg-violet-500/10 dark:text-violet-300' : 'bg-gradient-to-r from-fuchsia-500/10 to-cyan-500/10 text-slate-700 hover:from-fuchsia-500/20 hover:to-cyan-500/20 dark:text-slate-200' }}">
                            {{ __('ui.nav.admin') }}
                        </a>
                    @endif
                    <span class="hidden items-center gap-2 px-2 text-slate-400 sm:flex dark:text-slate-500">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-amber-400 to-rose-500 text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="text-slate-600 dark:text-slate-300">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-slate-600 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600 dark:border-slate-700 dark:text-slate-300 dark:hover:border-rose-500/40 dark:hover:bg-rose-500/10 dark:hover:text-rose-300">
                            {{ __('ui.nav.logout') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mt-1 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-4 py-2 text-center font-semibold text-white shadow-lg shadow-violet-500/25 transition hover:from-violet-700 hover:to-fuchsia-600 md:mt-0">
                        {{ __('ui.nav.login') }}
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        @if (session('status'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/80 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm backdrop-blur dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-500 text-xs text-white">&#10003;</span>
                {{ session('status') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200/80 bg-emerald-50/80 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm backdrop-blur dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200">
                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-emerald-500 text-xs text-white">&#10003;</span>
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200/70 bg-white/60 backdrop-blur dark:border-slate-800/80 dark:bg-slate-950/60">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-6 text-sm text-slate-500 sm:flex-row sm:px-6 dark:text-slate-400">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Blog') }}. {{ __('ui.brand.tagline') }}.</p>
            <p class="text-xs"> &middot; </p>
        </div>
    </footer>
</body>
</html>
