@extends('layouts.app')

@section('title', __('ui.nav.contact'))

@section('content')
    <div class="mx-auto max-w-5xl">
        <div class="overflow-hidden rounded-[2rem] border border-slate-200/70 bg-white/85 shadow-2xl shadow-violet-500/10 backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
            <div class="grid lg:grid-cols-5">
                <div class="relative overflow-hidden bg-gradient-to-br from-violet-600 via-fuchsia-600 to-cyan-500 p-8 text-white lg:col-span-2 sm:p-10">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
                        <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-white/15 blur-2xl"></div>
                        <div class="absolute -bottom-16 -left-10 h-52 w-52 rounded-full bg-cyan-300/25 blur-3xl"></div>
                    </div>
                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-widest backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                            {{ __('ui.contact.eyebrow') }}
                        </span>
                        <h1 class="mt-5 text-3xl font-black tracking-tight sm:text-4xl">{{ __('ui.contact.title') }}</h1>
                        <p class="mt-3 text-sm leading-relaxed text-white/85 sm:text-base">{{ __('ui.contact.subtitle') }}</p>

                        <div class="mt-10 rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur">
                            <div class="mb-3 grid h-11 w-11 place-items-center rounded-xl bg-white/20 text-xl">&#9993;</div>
                            <h2 class="text-lg font-bold">{{ __('ui.contact.info_title') }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-white/80">{{ __('ui.contact.info_text') }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 lg:col-span-3 sm:p-10">
                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                        @csrf

                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.contact.name') }}</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.contact.email') }}</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.contact.subject') }}</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                        </div>

                        <div>
                            <label for="message" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.contact.message') }}</label>
                            <textarea id="message" name="message" rows="5" required maxlength="5000" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">
                            <span>&#10148;</span> {{ __('ui.contact.send') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
