<section class="mx-auto w-full max-w-[1400px] space-y-6 px-1 pb-8 shop-shell sm:px-2 lg:px-4">
    @if (session('shop_success'))
        <div class="shop-card success-banner rounded-[1.75rem] border border-emerald-200 p-5 dark:border-emerald-800/50">
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg">
                    <flux:icon.check-circle class="h-6 w-6" />
                </div>
                <div>
                    <div class="text-sm font-semibold uppercase tracking-[0.22em] text-emerald-700 dark:text-emerald-300">Payment successful</div>
                    <div class="mt-1 text-2xl font-black tracking-tight text-zinc-950 dark:text-white">Thank you for your order.</div>
                    <div class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">{{ session('shop_success') }}</div>
                </div>
            </div>
        </div>
    @endif

    @if (session('shop_error'))
        <flux:callout color="rose" icon="x-circle">
            {{ session('shop_error') }}
        </flux:callout>
    @endif

    @if ($successMessage)
        <flux:callout color="emerald" icon="check-circle">
            {{ $successMessage }}
        </flux:callout>
    @endif

    @error('cart')
        <flux:callout color="rose" icon="x-circle">
            {{ $message }}
        </flux:callout>
    @enderror

    <div class="shop-card shop-topbar sticky top-2 z-[260] rounded-[1.5rem] border border-zinc-200 px-4 py-3 backdrop-blur dark:border-zinc-700">
        <div class="grid items-center gap-3 md:grid-cols-[1fr_auto_1fr]">
            <div class="flex min-w-0 items-center gap-3">
                <div class="shop-brand-mark flex h-11 w-11 items-center justify-center rounded-2xl text-sm font-black text-white shadow-lg">FP</div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-semibold uppercase tracking-[0.24em] text-zinc-500 dark:text-zinc-400">Premium farm commerce</p>
                    <h2 class="truncate text-lg font-black tracking-tight text-zinc-950 dark:text-white">FarmPoint</h2>
                </div>
            </div>

            <div class="hidden text-center md:block">
                <div class="text-xl font-black tracking-tight text-zinc-950 dark:text-white">Marketplace</div>
                <div class="text-xs text-zinc-500 dark:text-zinc-400">Warehouse to checkout in three steps</div>
            </div>

            <div class="flex justify-end">
                <button
                    type="button"
                    wire:click="toggleCart"
                    class="cart-toggle-button relative inline-flex h-11 w-11 items-center justify-center rounded-full"
                    aria-label="Open cart"
                >
                    <flux:icon.shopping-cart class="h-5 w-5" />
                    @if ($this->cartItemCount() > 0)
                        <span class="cart-badge absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full px-1 text-[11px] font-bold text-white">
                            {{ $this->cartItemCount() }}
                        </span>
                    @endif
                </button>
            </div>
        </div>
    </div>

    <div class="relative z-[1] space-y-6">
        @if (! $selectedWarehouseId)
            @include('livewire.shop.sections.warehouse-step')
        @elseif (! $selectedProductId)
            @include('livewire.shop.sections.product-step')
        @else
            @include('livewire.shop.sections.farmer-step')
        @endif
    </div>

    @include('livewire.shop.sections.cart-sidebar')
</section>
