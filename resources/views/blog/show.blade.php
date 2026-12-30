@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="mx-auto max-w-4xl">
        <a href="{{ route('blog.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-violet-600 transition hover:gap-3 hover:text-fuchsia-600 dark:text-violet-300 dark:hover:text-fuchsia-300">
            <span aria-hidden="true">&larr;</span> {{ __('ui.common.back') }}
        </a>

        <header class="relative overflow-hidden rounded-3xl border border-slate-200/70 bg-white/85 p-6 shadow-xl shadow-violet-500/5 backdrop-blur sm:p-8 dark:border-slate-800 dark:bg-slate-900/70">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-fuchsia-500 via-violet-500 to-cyan-400"></div>

            <div class="mb-4 flex flex-wrap items-center gap-3 text-sm text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 px-3 py-1 font-medium text-violet-700 dark:bg-violet-500/10 dark:text-violet-300">
                    <time datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->format('F j, Y') }}</time>
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-gradient-to-br from-amber-400 to-rose-500 text-xs font-bold text-white">{{ mb_strtoupper(mb_substr($post->user?->name ?? 'A', 0, 1)) }}</span>
                    {{ $post->user?->name ?? 'Author' }}
                </span>
                @unless ($post->is_published)
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">{{ __('ui.common.draft') }}</span>
                @endunless
            </div>

            <h1 class="bg-gradient-to-br from-slate-900 via-violet-900 to-fuchsia-800 bg-clip-text text-3xl font-black leading-tight tracking-tight text-transparent sm:text-5xl dark:from-white dark:via-violet-200 dark:to-fuchsia-200">
                {{ $post->title }}
            </h1>
        </header>

        @if ($post->image_path)
            <figure class="mt-6 overflow-hidden rounded-3xl border border-slate-200/70 bg-slate-100 shadow-xl shadow-violet-500/10 dark:border-slate-800 dark:bg-slate-900">
                <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="max-h-[32rem] w-full object-cover">
            </figure>
        @endif

        @if ($post->video_path)
            <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200/70 bg-black shadow-xl shadow-violet-500/10 dark:border-slate-800">
                <video controls class="aspect-video w-full" preload="metadata">
                    <source src="{{ asset('storage/'.$post->video_path) }}">
                    Your browser does not support the video tag.
                </video>
            </div>
        @elseif ($post->video_url)
            <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200/70 bg-black shadow-xl shadow-violet-500/10 dark:border-slate-800">
                <div class="aspect-video w-full">
                    <iframe src="{{ $post->videoEmbedUrl() }}" title="{{ $post->title }} video" class="h-full w-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            </div>
        @endif

        <div class="prose-readable mt-6 whitespace-pre-line rounded-3xl border border-slate-200/70 bg-white/85 p-6 text-base leading-8 text-slate-700 shadow-sm backdrop-blur sm:p-8 sm:text-lg dark:border-slate-800 dark:bg-slate-900/70 dark:text-slate-200">
            {{ $post->body }}
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-slate-200/70 bg-gradient-to-r from-violet-50/90 via-fuchsia-50/80 to-cyan-50/90 p-5 shadow-sm backdrop-blur dark:border-slate-800 dark:from-slate-900 dark:via-slate-900 dark:to-slate-900">
            <div class="flex flex-wrap items-center gap-4">
                <form method="POST" action="{{ route('blog.like', $post) }}" id="like-form">
                    @csrf
                    <button
                        type="submit"
                        id="like-button"
                        data-liked="{{ $liked ? '1' : '0' }}"
                        data-like-label="{{ __('ui.common.like') }}"
                        data-liked-label="{{ __('ui.common.liked') }}"
                        class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-bold transition-all duration-200 {{ $liked ? 'bg-gradient-to-r from-rose-500 to-pink-500 text-white shadow-lg shadow-rose-500/30' : 'bg-white/80 text-slate-700 hover:bg-rose-50 hover:text-rose-600 dark:bg-slate-800/80 dark:text-slate-200 dark:hover:bg-rose-950/60' }}"
                    >
                        <span class="text-base">&hearts;</span>
                        <span id="like-label">{{ $liked ? __('ui.common.liked') : __('ui.common.like') }}</span>
                        <span id="like-count" class="rounded-full bg-black/10 px-2 py-0.5 text-xs dark:bg-white/10">{{ $post->likes_count }}</span>
                    </button>
                </form>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ __('ui.post.share') }}</p>
            </div>
            <a href="#comments" class="inline-flex items-center gap-2 rounded-full bg-white/80 px-4 py-2 text-sm font-semibold text-violet-700 shadow-sm transition hover:bg-white dark:bg-slate-800/80 dark:text-violet-300">
                <span>&#128172;</span>
                <span id="comment-count">{{ $post->comments_count }}</span>
                {{ __('ui.common.comments') }}
            </a>
        </div>

        <section id="comments" class="mt-10 scroll-mt-24">
            <div class="mb-5 flex items-center gap-3">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.post.comments_heading') }}</h2>
                <span class="rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 px-2.5 py-0.5 text-xs font-bold text-white">{{ $post->comments_count }}</span>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('blog.comments.store', $post) }}" class="mb-8 rounded-3xl border border-slate-200/70 bg-white/85 p-5 shadow-sm backdrop-blur sm:p-6 dark:border-slate-800 dark:bg-slate-900/70">
                @csrf
                @guest
                    <div class="mb-4">
                        <label for="guest_name" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.post.name') }}</label>
                        <input id="guest_name" name="guest_name" type="text" value="{{ old('guest_name') }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
                    </div>
                @endguest

                <div class="mb-4">
                    <label for="body" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.post.leave_comment') }}</label>
                    <textarea id="body" name="body" rows="3" required maxlength="2000" placeholder="{{ __('ui.post.comment_placeholder') }}" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">{{ old('body') }}</textarea>
                </div>

                <button type="submit" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">
                    {{ __('ui.post.post_comment') }}
                </button>
            </form>

            <div class="space-y-3">
                @forelse ($post->comments as $comment)
                    <div class="rounded-2xl border border-slate-200/70 bg-white/85 p-4 shadow-sm backdrop-blur sm:p-5 dark:border-slate-800 dark:bg-slate-900/70">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($comment->authorName(), 0, 1)) }}</span>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $comment->authorName() }}</p>
                                    <p class="text-xs text-slate-400 dark:text-slate-500">{{ $comment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                        <p class="whitespace-pre-line pl-12 text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white/60 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900/40 dark:text-slate-400">{{ __('ui.post.no_comments') }}</p>
                @endforelse
            </div>
        </section>
    </article>
@endsection
