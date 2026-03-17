<x-layouts.app :title="__('Dashboard')">
    @if (auth()->user()?->isAdmin)
        <livewire:admin.dashboard />
    @else
        <div class="flex h-64 items-center justify-center rounded-2xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800/60">
            <p class="text-zinc-500 dark:text-zinc-400">You do not have access to this dashboard.</p>
        </div>
    @endif
</x-layouts.app>
