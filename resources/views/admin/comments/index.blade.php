@extends('layouts.app')

@section('title', __('ui.admin.comments_title'))

@section('content')
    @include('admin.partials.nav')

    <h1 class="mb-6 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.admin.comments_title') }}</h1>

    <div class="space-y-3">
        @forelse ($comments as $comment)
            <div class="rounded-2xl border border-slate-200/70 bg-white/85 p-4 shadow-sm backdrop-blur sm:p-5 dark:border-slate-800 dark:bg-slate-900/70">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 text-sm font-bold text-white">{{ mb_strtoupper(mb_substr($comment->authorName(), 0, 1)) }}</span>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                {{ $comment->authorName() }}
                                <span class="font-normal text-slate-400 dark:text-slate-500">{{ __('ui.admin.on') }}</span>
                                @if ($comment->post)
                                    <a href="{{ route('blog.show', $comment->post) }}" class="font-semibold text-violet-600 hover:text-fuchsia-600 dark:text-violet-300">{{ $comment->post->title }}</a>
                                @else
                                    <span class="text-slate-400">{{ __('ui.admin.deleted_post') }}</span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-xs text-slate-400 dark:text-slate-500">{{ $comment->created_at->format('M j, Y H:i') }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('{{ __('ui.admin.confirm.comment') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/30 dark:text-rose-300 dark:hover:bg-rose-500/10">{{ __('ui.common.delete') }}</button>
                    </form>
                </div>
                <p class="mt-3 whitespace-pre-line pl-0 text-sm leading-relaxed text-slate-600 sm:pl-13 dark:text-slate-300">{{ $comment->body }}</p>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-violet-300 bg-white/70 p-10 text-center text-sm text-slate-500 backdrop-blur dark:border-violet-500/30 dark:bg-slate-900/50 dark:text-slate-400">{{ __('ui.admin.no_comments') }}</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $comments->links() }}</div>
@endsection
