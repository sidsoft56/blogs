<nav class="mb-8 flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200/70 bg-white/80 p-2 text-sm font-semibold shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/70">
    <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-2 transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-lg shadow-violet-500/25' : 'text-slate-600 hover:bg-violet-50 hover:text-violet-700 dark:text-slate-300 dark:hover:bg-violet-500/10 dark:hover:text-violet-300' }}">
        {{ __('ui.admin.dashboard') }}
    </a>
    <a href="{{ route('admin.posts.index') }}" class="rounded-xl px-4 py-2 transition {{ request()->routeIs('admin.posts.*') ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-lg shadow-violet-500/25' : 'text-slate-600 hover:bg-violet-50 hover:text-violet-700 dark:text-slate-300 dark:hover:bg-violet-500/10 dark:hover:text-violet-300' }}">
        {{ __('ui.admin.posts') }}
    </a>
    <a href="{{ route('admin.comments.index') }}" class="rounded-xl px-4 py-2 transition {{ request()->routeIs('admin.comments.*') ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-lg shadow-violet-500/25' : 'text-slate-600 hover:bg-violet-50 hover:text-violet-700 dark:text-slate-300 dark:hover:bg-violet-500/10 dark:hover:text-violet-300' }}">
        {{ __('ui.admin.comments') }}
    </a>
    <a href="{{ route('admin.messages.index') }}" class="rounded-xl px-4 py-2 transition {{ request()->routeIs('admin.messages.*') ? 'bg-gradient-to-r from-violet-600 to-fuchsia-500 text-white shadow-lg shadow-violet-500/25' : 'text-slate-600 hover:bg-violet-50 hover:text-violet-700 dark:text-slate-300 dark:hover:bg-violet-500/10 dark:hover:text-violet-300' }}">
        {{ __('ui.admin.messages') }}
    </a>
</nav>
