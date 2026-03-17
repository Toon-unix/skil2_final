<article class="space-y-6">
    <section class="shop-card rounded-2xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:input wire:model.live.debounce.300ms="warehouseSearch" label="Search warehouse" placeholder="Search by warehouse name or location" />
    </section>

    @if ($this->warehouses->isEmpty())
        <flux:callout color="amber" icon="exclamation-triangle">
            No warehouses with available products were found.
        </flux:callout>
    @else
        <div class="grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
            @foreach ($this->warehouses as $warehouse)
                <div class="shop-choice-card warehouse-card rounded-[1.75rem] border p-5 text-left {{ (int) $selectedWarehouseId === (int) $warehouse->wareHouseId ? 'border-emerald-500 ring-2 ring-emerald-200 dark:border-emerald-400 dark:ring-emerald-900/60' : 'border-zinc-200 dark:border-zinc-700' }}">
                    <div class="mb-5 flex items-start justify-between gap-3">
                        <div class="warehouse-card-icon flex h-14 w-14 items-center justify-center rounded-2xl">
                            <flux:icon.building-storefront class="h-7 w-7" />
                        </div>
                        <span class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-semibold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                            {{ $warehouse->available_products_count }} products
                        </span>
                    </div>

                    <div class="space-y-2">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Warehouse hub</div>
                        <h3 class="text-2xl font-black tracking-tight text-zinc-950 dark:text-white">{{ $warehouse->name }}</h3>
                        <p class="text-sm leading-6 text-zinc-600 dark:text-zinc-300">{{ $warehouse->description ?: 'Professional fulfillment point with active product availability and farmer supply.' }}</p>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-zinc-200/80 pt-4 dark:border-zinc-700/80">
                        <div class="inline-flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
                            <flux:icon.map-pin class="h-4 w-4 text-emerald-600" />
                            {{ $warehouse->location ?: 'Location not specified' }}
                        </div>
                        <button
                            type="button"
                            wire:click="selectWarehouse({{ $warehouse->wareHouseId }})"
                            class="shop-cta-button"
                        >
                            Select warehouse
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</article>
