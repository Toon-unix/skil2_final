<article class="space-y-6">
    <section class="shop-card farmer-banner overflow-hidden rounded-[2rem] border border-zinc-200 bg-white p-6 sm:p-8 dark:border-zinc-700 dark:bg-zinc-900">
        <div class="grid gap-6 lg:grid-cols-[1fr_1.1fr] lg:items-center">
            <div class="product-banner-visual relative flex min-h-64 items-center justify-center overflow-hidden rounded-[1.75rem] px-6 text-zinc-900 dark:text-white">
                @if ($this->selectedProduct?->image_url)
                    <img src="{{ $this->selectedProduct?->image_url }}" alt="{{ $this->selectedProduct?->productType?->name ?? 'Selected product' }}" class="h-full w-full object-cover">
                @else
                    <div class="product-orb"></div>
                    <div class="relative z-10 text-center">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-[1.75rem] bg-white/85 text-3xl font-black shadow-xl dark:bg-zinc-900/85">
                            {{ \Illuminate\Support\Str::limit($this->selectedProduct?->productType?->name ?? 'P', 2, '') }}
                        </div>
                        <div class="mt-4 text-sm font-semibold uppercase tracking-[0.3em] text-zinc-600 dark:text-zinc-300">Selected product</div>
                    </div>
                @endif
            </div>

            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-amber-700 dark:border-amber-800/50 dark:bg-amber-950/30 dark:text-amber-300">
                    <flux:icon.user-circle class="h-4 w-4" />
                    Step 3 • Farmer Offers
                </div>

                <div>
                    <h2 class="text-4xl font-black tracking-tight text-zinc-950 dark:text-white">Choose the best farmer offer for {{ $this->selectedProduct?->productType?->name ?? 'this product' }}.</h2>
                    <p class="mt-2 text-base leading-7 text-zinc-600 dark:text-zinc-300">Offers are ordered by earliest arrival date first, so the fastest supply surfaces immediately. Adjust quantity with hard stock limits and add directly to your cart.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="warehouse-stat-card rounded-2xl p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Product</div>
                        <div class="mt-2 text-xl font-black text-zinc-950 dark:text-white">{{ $this->selectedProduct?->productType?->name ?? 'Product' }}</div>
                    </div>
                    <div class="warehouse-stat-card rounded-2xl p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Warehouse</div>
                        <div class="mt-2 text-xl font-black text-zinc-950 dark:text-white">{{ $this->selectedWarehouse?->name ?? 'Selected warehouse' }}</div>
                    </div>
                    <div class="warehouse-stat-card rounded-2xl p-4">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Offers</div>
                        <div class="mt-2 text-xl font-black text-zinc-950 dark:text-white">{{ $this->farmerOffers->count() }}</div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button" wire:click="goBackToProducts" class="shop-secondary-button">Back to products</button>
                    <button type="button" wire:click="openCart" class="shop-cta-button">Open cart</button>
                </div>
            </div>
        </div>
    </section>

    @if ($this->farmerOffers->isEmpty())
        <flux:text>No farmers with available stock for this product.</flux:text>
    @else
        <div class="space-y-4">
            @foreach ($this->farmerOffers as $offer)
                @php
                    $cartQty = (int) ($offer['cartQuantity'] ?? 0);
                    $rawRemaining = array_key_exists('remainingStock', $offer)
                        ? (int) ($offer['remainingStock'] ?? 0)
                        : ((int) ($offer['availableStock'] ?? 0) - $cartQty);
                    $canAdd = max(0, $rawRemaining);
                @endphp
                <div class="relative z-0 shop-farmer-card premium-farmer-row rounded-[1.75rem] border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="relative z-0 shop-farmer-card premium-farmer-row rounded-[1.75rem] border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="grid gap-4 xl:grid-cols-[1.3fr_.8fr_.9fr_1fr_auto] xl:items-center">
                        <div class="flex items-center gap-4">
                            <div class="farmer-avatar flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl bg-zinc-100 dark:bg-zinc-800">
                                @if (! empty($offer['farmImage']))
                                    <img src="{{ $offer['farmImage'] }}" alt="{{ $offer['farmerName'] }}" class="h-full w-full object-cover">
                                @else
                                    <span class="text-lg font-black text-zinc-700 dark:text-zinc-200">{{ \Illuminate\Support\Str::substr($offer['farmerName'], 0, 2) }}</span>
                                @endif
                            </div>

                            <div>
                                <div class="text-lg font-black tracking-tight text-zinc-950 dark:text-white">{{ $offer['farmerName'] }}</div>
                                <div class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $offer['farmName'] ?? 'Independent farm' }}</div>
                                <div class="mt-2 text-sm font-semibold text-zinc-700 dark:text-zinc-200">
                                    Prijs per artikel: <span class="font-black text-zinc-950 dark:text-white">EUR {{ number_format((float) ($offer['unitPrice'] ?? 0), 2) }}</span>
                                </div>
                                <button type="button" wire:click="toggleFarmerInfo({{ $offer['farmerId'] }})" class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 transition hover:text-emerald-800 dark:text-emerald-300 dark:hover:text-emerald-200">
                                    <flux:icon.sparkles class="h-4 w-4" />
                                    Farm details
                                </button>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 dark:border-emerald-800/50 dark:bg-emerald-950/30">
                            <div class="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-700 dark:text-emerald-300">Available stock</div>
                            <div class="mt-2 text-3xl font-black text-emerald-800 dark:text-emerald-200">{{ $offer['availableStock'] }}</div>
                            <div class="mt-1 text-xs text-emerald-700 dark:text-emerald-300">
                                In cart: {{ $cartQty }} • Can add: {{ $canAdd }}
                            </div>
                        </div>

                        <div class="rounded-2xl border border-zinc-200 bg-zinc-50 px-4 py-3 dark:border-zinc-700 dark:bg-zinc-800/70">
                            <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">
                                <flux:icon.calendar-days class="h-4 w-4" />
                                Arrival
                            </div>
                            <div class="mt-2 text-base font-bold text-zinc-950 dark:text-white">
                                {{ $offer['earliestArrival'] ? \Illuminate\Support\Carbon::parse($offer['earliestArrival'])->format('d-m-Y H:i') : 'Unknown' }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.22em] text-zinc-500 dark:text-zinc-400">Quantity</div>
                            <div class="mt-2 flex items-center rounded-2xl border border-zinc-200 bg-white p-1 shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                                <button type="button" wire:click="decreaseQuantity({{ $selectedProductId }}, {{ $offer['farmerId'] }})" class="quantity-stepper">-</button>
                                <input
                                    type="number"
                                    min="1"
                                    max="{{ max(1, $canAdd) }}"
                                    value="{{ max(1, min(max(1, $canAdd), (int) ($quantities[$selectedProductId.'-'.$offer['farmerId']] ?? 1))) }}"
                                    wire:change="setQuantity({{ $selectedProductId }}, {{ $offer['farmerId'] }}, {{ max(1, $canAdd) }}, $event.target.value)"
                                    class="quantity-input"
                                >
                                <button type="button" wire:click="increaseQuantity({{ $selectedProductId }}, {{ $offer['farmerId'] }}, {{ max(1, $canAdd) }})" class="quantity-stepper">+</button>
                            </div>
                        </div>

                        <div class="flex justify-end xl:justify-start">
                            <button
                                type="button"
                                wire:click="addToCart({{ $offer['farmerId'] }})"
                                @disabled($canAdd <= 0)
                                class="shop-cta-button w-full justify-center disabled:cursor-not-allowed disabled:opacity-50 xl:w-auto"
                            >
                                {{ ($canAdd <= 0) ? 'Out of stock' : 'Add to cart' }}
                            </button>
                        </div>
                    </div>

                    @if ($expandedFarmerInfo[$offer['farmerId']] ?? false)
                        <div class="mt-4 rounded-[1.5rem] border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800/60">
                            <div class="text-sm font-semibold">Farmer details</div>
                            <div class="mt-2 grid gap-2 text-sm text-zinc-600 dark:text-zinc-300 md:grid-cols-2">
                                <div>Name: {{ $offer['farmerName'] }}</div>
                                <div>Farm: {{ $offer['farmName'] ?? 'Not specified' }}</div>
                                <div class="md:col-span-2">Description: {{ $offer['farmDescription'] ?? 'No description available' }}</div>
                                <div>Current stock: {{ $offer['availableStock'] }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</article>
