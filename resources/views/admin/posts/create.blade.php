@extends('layouts.app')

@section('title', __('ui.admin.create_title'))

@section('content')
    @include('admin.partials.nav')

    <h1 class="mb-6 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ __('ui.admin.create_title') }}</h1>

    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5 rounded-2xl border border-slate-200/70 bg-white/85 p-6 shadow-sm backdrop-blur sm:p-8 dark:border-slate-800 dark:bg-slate-900/70">
        @csrf

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.admin.form.title') }}</label>
            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required maxlength="255" placeholder="{{ __('ui.admin.form.title_placeholder') }}" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
        </div>

        <div>
            <label for="body" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.admin.form.body') }}</label>
            <textarea id="body" name="body" rows="10" required placeholder="{{ __('ui.admin.form.body_placeholder') }}" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">{{ old('body', $post->body) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="image" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.admin.form.image') }}</label>
                <input id="image" name="image" type="file" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-gradient-to-r file:from-violet-600 file:to-fuchsia-500 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:from-violet-700 hover:file:to-fuchsia-600 dark:text-slate-300">
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ __('ui.admin.form.image_help') }}</p>
            </div>
            <div>
                <label for="video" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.admin.form.video') }}</label>
                <input id="video" name="video" type="file" accept="video/mp4,video/webm,video/ogg" class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-gradient-to-r file:from-violet-600 file:to-fuchsia-500 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:from-violet-700 hover:file:to-fuchsia-600 dark:text-slate-300">
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ __('ui.admin.form.video_help') }}</p>
            </div>
        </div>

        <div>
            <label for="video_url" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ __('ui.admin.form.video_url') }}</label>
            <input id="video_url" name="video_url" type="url" value="{{ old('video_url', $post->video_url) }}" placeholder="{{ __('ui.admin.form.video_url_placeholder') }}" class="w-full rounded-xl border border-slate-200 bg-white/80 px-3.5 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-violet-400 focus:ring-4 focus:ring-violet-500/10 dark:border-slate-700 dark:bg-slate-950/60 dark:text-slate-100">
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">{{ __('ui.admin.form.video_url_help') }}</p>
        </div>

        <input type="hidden" name="is_published" value="0">
        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="h-4 w-4 rounded border-slate-300 accent-violet-600">
            {{ __('ui.admin.form.publish') }}
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-violet-500/25 transition hover:-translate-y-0.5 hover:from-violet-700 hover:to-fuchsia-600">{{ __('ui.admin.form.create') }}</button>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white">{{ __('ui.common.cancel') }}</a>
        </div>
    </form>
@endsection
