@extends('layouts.app')

@section('title', __('ui.nav.home'))

@section('content')
    <section class="relative overflow-hidden rounded-[2rem] border border-white/40 bg-gradient-to-br from-violet-600 via-fuchsia-600 to-cyan-500 p-8 text-white shadow-2xl shadow-violet-500/25 sm:p-12">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/15 blur-2xl"></div>
            <div class="absolute -bottom-24 -left-10 h-72 w-72 rounded-full bg-cyan-300/25 blur-3xl"></div>
            <div class="absolute left-1/2 top-1/2 h-48 w-48 -translate-x-1/2 -translate-y-1/2 rounded-full bg-amber-300/20 blur-3xl"></div>
        </div>

        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/15 px-3 py-1 text-xs font-semibold uppercase tracking-widest backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                    {{ __('ui.home.eyebrow') }}
                </span>
                <h1 class="mt-5 text-4xl font-black leading-tight tracking-tight sm:text-5xl">
                    {{ __('ui.home.title') }}
                </h1>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                    {{ __('ui.home.subtitle') }}
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="#posts" class="rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-violet-700 shadow-lg transition hover:-translate-y-0.5 hover:bg-amber-50">
                        {{ __('ui.home.hero_cta') }}
                    </a>
                    <a href="{{ route('contact.show') }}" class="rounded-xl border border-white/40 bg-white/10 px-5 py-2.5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                        {{ __('ui.home.contact_cta') }}
                    </a>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-4 rounded-2xl border border-white/25 bg-white/10 p-4 backdrop-blur">
                <div class="grid h-14 w-14 place-items-center rounded-2xl bg-white/20 text-2xl">
                    &#9998;
                </div>
                <div>
                    <p class="text-3xl font-black leading-none">{{ $posts->total() }}</p>
                    <p class="mt-1 text-xs font-medium uppercase tracking-wider text-white/75">{{ __('ui.home.stories') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="posts" class="mt-12 scroll-mt-24">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.home.stories') }}</h2>
            <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-bold text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">{{ $posts->total() }}</span>
        </div>

        @if ($posts->isEmpty())
            <div class="rounded-3xl border border-dashed border-violet-300 bg-white/70 p-12 text-center text-slate-500 backdrop-blur dark:border-violet-500/30 dark:bg-slate-900/50 dark:text-slate-400">
                {{ __('ui.home.empty') }}
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group relative flex flex-col overflow-hidden rounded-3xl border border-slate-200/70 bg-white/85 shadow-sm backdrop-blur transition duration-300 hover:-translate-y-1 hover:border-violet-200 hover:shadow-2xl hover:shadow-violet-500/10 dark:border-slate-800 dark:bg-slate-900/70 dark:hover:border-violet-500/30">
                        <div class="h-1.5 bg-gradient-to-r from-fuchsia-500 via-violet-500 to-cyan-400"></div>

                        @if ($post->image_path)
                            <a href="{{ route('blog.show', $post) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/30 via-transparent to-transparent opacity-70"></div>
                            </a>
                        @else
                            <a href="{{ route('blog.show', $post) }}" class="relative flex aspect-[16/10] items-center justify-center overflow-hidden bg-gradient-to-br from-violet-500/15 via-fuchsia-500/15 to-cyan-400/20 dark:from-violet-500/15 dark:via-fuchsia-500/10 dark:to-cyan-400/10">
                                <span class="text-6xl font-black text-violet-500/30 transition duration-500 group-hover:scale-110 dark:text-violet-300/20">{{ mb_strtoupper(mb_substr($post->title, 0, 1)) }}</span>
                            </a>
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-3 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('M j, Y') }}</time>
                                @if ($post->image_path)
                                    <span class="rounded-full bg-sky-100 px-2 py-0.5 font-semibold text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">{{ __('ui.common.photo') }}</span>
                                @endif
                                @if ($post->video_path || $post->video_url)
                                    <span class="rounded-full bg-fuchsia-100 px-2 py-0.5 font-semibold text-fuchsia-700 dark:bg-fuchsia-500/15 dark:text-fuchsia-300">{{ __('ui.common.video') }}</span>
                                @endif
                                @unless ($post->is_published)
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">{{ __('ui.common.draft') }}</span>
                                @endunless
                            </div>

                            <h3 class="text-lg font-bold leading-snug text-slate-900 dark:text-white">
                                <a href="{{ route('blog.show', $post) }}" class="transition group-hover:text-violet-600 dark:group-hover:text-violet-300">{{ $post->title }}</a>
                            </h3>

                            <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $post->excerpt() }}</p>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs dark:border-slate-800">
                                <span class="flex items-center gap-2 font-medium text-slate-600 dark:text-slate-300">
                                    <span class="grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-amber-400 to-rose-500 text-[11px] font-bold text-white">{{ mb_strtoupper(mb_substr($post->user?->name ?? 'A', 0, 1)) }}</span>
                                    {{ $post->user?->name ?? 'Author' }}
                                </span>
                                <span class="flex items-center gap-3 text-slate-500 dark:text-slate-400">
                                    <span class="inline-flex items-center gap-1"><span class="text-rose-500">&hearts;</span> {{ $post->likes_count }}</span>
                                    <span class="inline-flex items-center gap-1"><span class="text-violet-500">&#128172;</span> {{ $post->comments_count }}</span>
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
@endsection
