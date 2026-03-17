<div class="shop-card shop-hero rounded-3xl border border-zinc-200/70 bg-gradient-to-r from-emerald-50 via-cyan-50 to-white p-6 dark:border-zinc-700 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-800">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-2xl font-semibold tracking-tight">Marketplace</h2>
            <p class="text-sm text-zinc-600 dark:text-zinc-300">A modern shopping flow from warehouse to checkout.</p>
        </div>
        <div class="rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-zinc-700 shadow-sm dark:bg-zinc-800 dark:text-zinc-200">
            {{ count($cart) }} item(s) in cart
        </div>
    </div>

    <div class="grid gap-2 text-sm md:grid-cols-3">
        <div class="rounded-xl p-3 {{ $selectedWarehouseId ? 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-100' : 'bg-white/70 dark:bg-zinc-800/70' }}">
            <span class="font-semibold">Step 1</span>
            <div class="text-xs opacity-80">Warehouse</div>
        </div>
        <div class="rounded-xl p-3 {{ $selectedProductId ? 'bg-cyan-100 text-cyan-900 dark:bg-cyan-950/60 dark:text-cyan-100' : 'bg-white/70 dark:bg-zinc-800/70' }}">
            <span class="font-semibold">Step 2</span>
            <div class="text-xs opacity-80">Product</div>
        </div>
        <div class="rounded-xl p-3 {{ !empty($cart) ? 'bg-amber-100 text-amber-900 dark:bg-amber-950/60 dark:text-amber-100' : 'bg-white/70 dark:bg-zinc-800/70' }}">
            <span class="font-semibold">Step 3</span>
            <div class="text-xs opacity-80">Checkout</div>
        </div>
    </div>
</div>
