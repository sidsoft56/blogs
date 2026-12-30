@extends('layouts.app')

@section('title', __('ui.admin.dashboard'))

@section('content')
    @include('admin.partials.nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.admin.title') }}</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('ui.brand.tagline') }}</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">
            + {{ __('ui.common.new_post') }}
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="relative overflow-hidden rounded-2xl border border-white/50 bg-gradient-to-br from-violet-600 to-indigo-600 p-5 text-white shadow-xl shadow-violet-500/20">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/15 blur-xl"></div>
            <p class="relative text-sm font-medium text-white/80">{{ __('ui.admin.stats.posts') }}</p>
            <p class="relative mt-2 text-4xl font-black">{{ $stats['posts'] }}</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-white/50 bg-gradient-to-br from-fuchsia-600 to-rose-500 p-5 text-white shadow-xl shadow-fuchsia-500/20">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/15 blur-xl"></div>
            <p class="relative text-sm font-medium text-white/80">{{ __('ui.admin.stats.comments') }}</p>
            <p class="relative mt-2 text-4xl font-black">{{ $stats['comments'] }}</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-white/50 bg-gradient-to-br from-amber-500 to-orange-500 p-5 text-white shadow-xl shadow-amber-500/20">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/15 blur-xl"></div>
            <p class="relative text-sm font-medium text-white/80">{{ __('ui.admin.stats.likes') }}</p>
            <p class="relative mt-2 text-4xl font-black">{{ $stats['likes'] }}</p>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-white/50 bg-gradient-to-br from-emerald-500 to-cyan-600 p-5 text-white shadow-xl shadow-emerald-500/20">
            <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/15 blur-xl"></div>
            <p class="relative text-sm font-medium text-white/80">{{ __('ui.admin.stats.unread') }}</p>
            <p class="relative mt-2 text-4xl font-black">{{ $stats['unread_messages'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200/70 bg-white/85 p-5 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('ui.admin.recent_posts') }}</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-violet-600 hover:text-fuchsia-600 dark:text-violet-300">{{ __('ui.admin.view_all') }}</a>
            </div>
            @forelse ($recentPosts as $post)
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-3 text-sm last:border-0 dark:border-slate-800">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-800 dark:text-slate-100">{{ $post->title }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $post->created_at->format('M j, Y') }} &middot;
                            <span class="{{ $post->is_published ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                {{ $post->is_published ? __('ui.admin.published') : __('ui.admin.draft') }}
                            </span>
                        </p>
                    </div>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="shrink-0 rounded-lg bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700 hover:bg-violet-100 dark:bg-violet-500/10 dark:text-violet-300">{{ __('ui.common.edit') }}</a>
                </div>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('ui.admin.no_posts') }}</p>
            @endforelse
        </section>

        <section class="rounded-2xl border border-slate-200/70 bg-white/85 p-5 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('ui.admin.recent_messages') }}</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-violet-600 hover:text-fuchsia-600 dark:text-violet-300">{{ __('ui.admin.view_all') }}</a>
            </div>
            @forelse ($recentMessages as $message)
                <div class="border-b border-slate-100 py-3 text-sm last:border-0 dark:border-slate-800">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-semibold text-slate-800 dark:text-slate-100">{{ $message->name }}</p>
                        @unless ($message->is_read)
                            <span class="rounded-full bg-fuchsia-100 px-2 py-0.5 text-xs font-semibold text-fuchsia-700 dark:bg-fuchsia-500/15 dark:text-fuchsia-300">{{ __('ui.admin.unread') }}</span>
                        @endunless
                    </div>
                    <p class="mt-1 truncate text-slate-600 dark:text-slate-400">{{ $message->subject ?: $message->message }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('ui.admin.no_messages') }}</p>
            @endforelse
        </section>
    </div>
@endsection
