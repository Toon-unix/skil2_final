<x-layouts.farm-point title="Access denied" description="You do not have access to this area.">
    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="shop-card overflow-hidden rounded-[2rem] border border-zinc-200 bg-white p-8 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 sm:p-10">
            <div class="grid gap-8 lg:grid-cols-[0.7fr_1fr] lg:items-center">
                <div class="flex min-h-72 items-center justify-center rounded-[1.75rem] bg-gradient-to-br from-zinc-950 via-emerald-900 to-emerald-600 text-white">
                    <div class="text-center">
                        <div class="text-sm font-semibold uppercase tracking-[0.3em] text-white/70">Access</div>
                        <div class="mt-3 text-7xl font-black tracking-tight">403</div>
                    </div>
                </div>

                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-rose-700 dark:border-rose-800/50 dark:bg-rose-950/30 dark:text-rose-300">
                        <flux:icon.shield-exclamation class="h-4 w-4" />
                        Restricted area
                    </div>
                    <h1 class="mt-4 text-4xl font-black tracking-tight text-zinc-950 dark:text-white">You do not have access to the marketplace.</h1>
                    <p class="mt-3 max-w-xl text-base leading-7 text-zinc-600 dark:text-zinc-300">Only users with the client role can browse warehouses, add products to the cart, and place orders. If this account should have access, update the assigned role first.</p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('dashboard') }}" class="shop-cta-button">Go to dashboard</a>
                        <a href="{{ route('home') }}" class="shop-secondary-button">Back to home</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.farm-point>