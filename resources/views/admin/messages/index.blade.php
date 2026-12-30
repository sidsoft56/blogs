@extends('layouts.app')

@section('title', __('ui.admin.messages_title'))

@section('content')
    @include('admin.partials.nav')

    <h1 class="mb-6 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.admin.messages_title') }}</h1>

    <div class="space-y-3">
        @forelse ($messages as $message)
            <div class="rounded-2xl border {{ $message->is_read ? 'border-slate-200/70 dark:border-slate-800' : 'border-violet-300/80 dark:border-violet-500/40' }} bg-white/85 p-5 shadow-sm backdrop-blur dark:bg-slate-900/70">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ $message->subject ?: __('ui.admin.no_subject') }}</h2>
                            @unless ($message->is_read)
                                <span class="rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-500 px-2.5 py-0.5 text-xs font-semibold text-white">{{ __('ui.admin.unread') }}</span>
                            @endunless
                        </div>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ __('ui.admin.from') }} <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $message->name }}</span>
                            &lt;<a href="mailto:{{ $message->email }}" class="text-violet-600 hover:underline dark:text-violet-300">{{ $message->email }}</a>&gt;
                            &middot; {{ $message->created_at->format('M j, Y H:i') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @unless ($message->is_read)
                            <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-lg border border-violet-200 px-3 py-1.5 text-xs font-semibold text-violet-700 transition hover:bg-violet-50 dark:border-violet-500/30 dark:text-violet-300 dark:hover:bg-violet-500/10">{{ __('ui.admin.mark_read') }}</button>
                            </form>
                        @endunless
                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('{{ __('ui.admin.confirm.message') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/30 dark:text-rose-300 dark:hover:bg-rose-500/10">{{ __('ui.common.delete') }}</button>
                        </form>
                    </div>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $message->message }}</p>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-violet-300 bg-white/70 p-10 text-center text-sm text-slate-500 backdrop-blur dark:border-violet-500/30 dark:bg-slate-900/50 dark:text-slate-400">{{ __('ui.admin.no_messages') }}</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>
@endsection
