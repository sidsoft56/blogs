@extends('layouts.app')

@section('title', __('ui.admin.posts_title'))

@section('content')
    @include('admin.partials.nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.admin.posts_title') }}</h1>
        <a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">
            + {{ __('ui.common.new_post') }}
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/70 bg-white/85 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-gradient-to-r from-violet-50 via-fuchsia-50 to-cyan-50 text-left text-xs font-bold uppercase tracking-wide text-slate-600 dark:from-slate-800/80 dark:via-slate-800/80 dark:to-slate-800/80 dark:text-slate-300">
                    <tr>
                        <th class="px-4 py-3">{{ __('ui.admin.columns.title') }}</th>
                        <th class="px-4 py-3">{{ __('ui.admin.columns.status') }}</th>
                        <th class="px-4 py-3">{{ __('ui.admin.columns.likes') }}</th>
                        <th class="px-4 py-3">{{ __('ui.admin.columns.comments') }}</th>
                        <th class="px-4 py-3">{{ __('ui.admin.columns.date') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('ui.admin.columns.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($posts as $post)
                        <tr class="transition hover:bg-violet-50/40 dark:hover:bg-violet-500/5">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $post->title }}</p>
                                <p class="text-xs text-slate-400 dark:text-slate-500">{{ $post->slug }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $post->is_published ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' }}">
                                    {{ $post->is_published ? __('ui.admin.published') : __('ui.admin.draft') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $post->likes_count }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $post->comments_count }}</td>
                            <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ $post->created_at->format('M j, Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('blog.show', $post) }}" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">{{ __('ui.common.view') }}</a>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-lg border border-violet-200 px-2.5 py-1 text-xs font-semibold text-violet-700 transition hover:bg-violet-50 dark:border-violet-500/30 dark:text-violet-300 dark:hover:bg-violet-500/10">{{ __('ui.common.edit') }}</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('{{ __('ui.admin.confirm.post') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/30 dark:text-rose-300 dark:hover:bg-rose-500/10">{{ __('ui.common.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">{{ __('ui.admin.no_posts') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
@endsection
