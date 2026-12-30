@extends('layouts.app')

@section('title', __('ui.nav.login'))

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="overflow-hidden rounded-[2rem] border border-slate-200/70 bg-white/85 shadow-2xl shadow-violet-500/10 backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
            <div class="grid md:grid-cols-2">
                <div class="relative hidden overflow-hidden bg-gradient-to-br from-violet-600 via-fuchsia-600 to-cyan-500 p-10 text-white md:flex md:flex-col md:justify-between">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                        <div class="absolute -right-10 -top-10 h-44 w-44 rounded-full bg-white/15 blur-2xl"></div>
                        <div class="absolute -bottom-16 -left-10 h-56 w-56 rounded-full bg-cyan-300/25 blur-3xl"></div>
                    </div>
                    <div class="relative">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white/20 text-xl font-black backdrop-blur">B</span>
                        <p class="mt-6 text-xs font-semibold uppercase tracking-widest text-white/75">{{ __('ui.auth.eyebrow') }}</p>
                        <h1 class="mt-2 text-3xl font-black leading-tight">{{ __('ui.brand.tagline') }}</h1>
                    </div>
                    <p class="relative mt-10 text-sm text-white/80">{{ __('ui.auth.hint') }}</p>
                </div>

                <div class="p-6 sm:p-10">
                    <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-violet-700 dark:bg-violet-500/10 dark:text-violet-300">
                        {{ __('ui.auth.eyebrow') }}
                    </span>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.auth.title') }}</h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ __('ui.auth.subtitle') }}</p>

                    @if ($errors->any())
                        <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.auth.email') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                        </div>
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.auth.password') }}</label>
                            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 accent-violet-600">
                            {{ __('ui.auth.remember') }}
                        </label>
                        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">
                            {{ __('ui.auth.submit') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
