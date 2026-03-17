<article class="space-y-6">
    <section class="shop-card product-stage overflow-hidden rounded-[2rem] border border-zinc-200 bg-white p-6 sm:p-8 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="grid gap-5 lg:grid-cols-[1.2fr_.8fr] lg:items-end">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full border border-cyan-200 bg-cyan-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-700 dark:border-cyan-800/50 dark:bg-cyan-950/30 dark:text-cyan-300">
                    <flux:icon.shopping-bag class="h-4 w-4" />
                    Step 2 • Product Selection
                </div>

                <div>
                    <h2 class="text-4xl font-black tracking-tight text-zinc-950 dark:text-white">Explore the catalog inside {{ $this->selectedWarehouse?->name }}.</h2>
                    <p class="mt-2 max-w-2xl text-base leading-7 text-zinc-600 dark:text-zinc-300">Premium product browsing, clean cards, fast filters, and direct access to farmer offers for each available item.</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-start gap-3 lg:justify-end">
                <button type="button" wire:click="goBackToWarehouses" class="shop-secondary-button">Back to warehouses</button>
                <div class="rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-800/70">
                    <div class="text-zinc-500 dark:text-zinc-400">Products found</div>
                    <div class="text-2xl font-black text-zinc-950 dark:text-white">{{ $this->products->count() }}</div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-3 xl:grid-cols-[1.2fr_auto] xl:items-end">
            <div>
                <flux:input wire:model.live.debounce.250ms="productSearch" label="Search product" placeholder="Search by product type or description" />
            </div>
            <div class="flex flex-wrap gap-2 xl:justify-end">
                <button type="button" wire:click="applyProductSearch" class="shop-cta-button">Search catalog</button>
                <button type="button" wire:click="clearProductSearch" class="shop-secondary-button">Reset</button>
            </div>
        </div>

        <div class="mt-4 rounded-[1.5rem] border border-zinc-200 bg-zinc-50/80 p-4 dark:border-zinc-700 dark:bg-zinc-800/50">
            <div class="mb-3 flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Sort</span>
                <button type="button" wire:click="setSort('recommended')" class="market-pill {{ $sortBy === 'recommended' ? 'market-pill-active' : '' }}">Recommended</button>
                <button type="button" wire:click="setSort('price_low_high')" class="market-pill {{ $sortBy === 'price_low_high' ? 'market-pill-active' : '' }}">Price low-high</button>
                <button type="button" wire:click="setSort('price_high_low')" class="market-pill {{ $sortBy === 'price_high_low' ? 'market-pill-active' : '' }}">Price high-low</button>
                <button type="button" wire:click="setSort('arrival_soonest')" class="market-pill {{ $sortBy === 'arrival_soonest' ? 'market-pill-active' : '' }}">Arrival soonest</button>
            </div>

            @if ($this->productTypes->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Type</span>
                    <button type="button" wire:click="selectProductType(null)" class="market-pill {{ $productTypeFilterId === null ? 'market-pill-active' : '' }}">All</button>
                    @foreach ($this->productTypes as $type)
                        <button type="button" wire:click="selectProductType({{ $type->productTypeId }})" class="market-pill {{ (int) $productTypeFilterId === (int) $type->productTypeId ? 'market-pill-active' : '' }}">{{ $type->name }}</button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($this->products->isEmpty())
        <flux:text>No products available in this warehouse.</flux:text>
    @else
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($this->products as $product)
                <div class="relative z-0 shop-choice-card product-card overflow-hidden rounded-[1.75rem] border {{ (int) $selectedProductId === (int) $product->productId ? 'border-cyan-500 ring-2 ring-cyan-200 dark:border-cyan-400 dark:ring-cyan-900/60' : 'border-zinc-200 dark:border-zinc-700' }}">
                    <div class="product-showcase relative flex h-56 items-center justify-center overflow-hidden px-6 text-zinc-900 dark:text-white">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->productType?->name ?? 'Product image' }}" class="h-full w-full object-cover">
                        @else
                            <div class="product-orb"></div>
                            <div class="relative z-10 text-center">
                                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-[1.5rem] bg-white/85 shadow-lg dark:bg-zinc-900/85">
                                    <span class="text-2xl font-black tracking-tight">{{ \Illuminate\Support\Str::limit($product->productType?->name ?? 'P', 2, '') }}</span>
                                </div>
                                <div class="mt-4 text-xs font-semibold uppercase tracking-[0.28em] text-zinc-600 dark:text-zinc-300">{{ $product->productType?->name ?? 'Unknown type' }}</div>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-4 p-5">
                        <div>
                            <h3 class="text-xl font-black tracking-tight text-zinc-950 dark:text-white">{{ $product->productType?->name ?? 'Product' }}</h3>
                            <p class="mt-2 min-h-12 text-sm leading-6 text-zinc-600 dark:text-zinc-300">{{ $product->description ?: 'Fresh inventory prepared for fast ordering and direct farmer sourcing.' }}</p>
                        </div>

                        <div class="flex items-center justify-end">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Prijs per artikel</div>
                                <div class="mt-1 text-2xl font-black text-zinc-950 dark:text-white">EUR {{ number_format((float) ($product->displayPrice ?? $product->price), 2) }}</div>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300">Ready to order</span>
                        </div>

                        <button
                            type="button"
                            wire:click="selectProduct({{ $product->productId }})"
                            class="shop-cta-button w-full justify-center"
                        >
                            View offers
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</article>
