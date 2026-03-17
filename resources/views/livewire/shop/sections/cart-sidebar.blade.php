@if ($showCart)
    <div class="fixed inset-0 z-[300]" wire:click="closeCart">
        <div class="absolute inset-0 bg-zinc-900/50 backdrop-blur-[1px]"></div>
    </div>

    <aside class="fixed inset-y-0 right-0 z-[310] w-full max-w-xl border-l border-zinc-200 bg-white shadow-2xl dark:border-zinc-700 dark:bg-zinc-900">
        <div class="flex h-full flex-col">
            <div class="border-b border-zinc-200 p-5 dark:border-zinc-700">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <flux:heading size="lg">Your cart</flux:heading>
                        <flux:text class="text-zinc-500 dark:text-zinc-400">{{ $this->cartItemCount() }} item(s)</flux:text>
                    </div>
                    <button
                        type="button"
                        wire:click.stop="closeCart"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-500 hover:text-zinc-900 dark:border-zinc-600 dark:text-zinc-300 dark:hover:text-zinc-100"
                        aria-label="Close cart"
                    >
                        <flux:icon.x-mark class="h-5 w-5" />
                    </button>
                </div>
                <div class="mt-3 rounded-xl border border-zinc-200 bg-zinc-50 px-4 py-3 text-sm dark:border-zinc-700 dark:bg-zinc-800/60">
                    <div class="text-zinc-500 dark:text-zinc-400">Current total</div>
                    <div class="mt-1 text-2xl font-bold text-zinc-950 dark:text-white">EUR {{ number_format($this->cartTotal(), 2) }}</div>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4">
                @if (empty($cart))
                    <div class="rounded-[1.75rem] border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                        <div class="text-sm text-zinc-500 dark:text-zinc-400">Your cart is empty.</div>
                        <div class="mt-1 text-xs text-zinc-400 dark:text-zinc-500">Select a product and add quantities to get started.</div>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($cart as $key => $item)
                            <div class="rounded-xl border border-zinc-200 p-3 dark:border-zinc-700">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-zinc-100 text-sm font-bold text-zinc-900 dark:bg-zinc-800 dark:text-white">
                                            @if (! empty($item['productImage']))
                                                <img src="{{ $item['productImage'] }}" alt="{{ $item['productType'] ?? 'Product' }}" class="h-full w-full object-cover">
                                            @else
                                                {{ \Illuminate\Support\Str::limit($item['productType'] ?? 'P', 2, '') }}
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-semibold text-zinc-950 dark:text-white">{{ $item['productType'] ?? 'Unknown product' }}</div>
                                            <div class="text-sm text-zinc-500 dark:text-zinc-400">{{ $item['productDescription'] ?? '' }}</div>
                                            <div class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Farmer: {{ $item['farmerName'] }}</div>
                                        </div>
                                    </div>
                                    <button type="button" wire:click="removeFromCart('{{ $key }}')" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-rose-200 text-rose-600 hover:bg-rose-50 dark:border-rose-900/60 dark:text-rose-300 dark:hover:bg-rose-950/30" aria-label="Remove item">
                                        <flux:icon.trash class="h-4 w-4" />
                                    </button>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                                    <div class="text-zinc-600 dark:text-zinc-300">Price: EUR {{ number_format((float) $item['unitPrice'], 2) }}</div>

                                    <div class="inline-flex items-center gap-2 rounded-full border border-zinc-200 px-2 py-1 dark:border-zinc-700">
                                        <button type="button" wire:click="decreaseCartLineQuantity('{{ $key }}')" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700">-</button>
                                        <span class="min-w-6 text-center font-semibold text-zinc-900 dark:text-zinc-100">{{ $item['quantity'] }}</span>
                                        <button type="button" wire:click="increaseCartLineQuantity('{{ $key }}')" class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-zinc-100 text-zinc-700 hover:bg-zinc-200 dark:bg-zinc-800 dark:text-zinc-100 dark:hover:bg-zinc-700">+</button>
                                    </div>

                                    <div class="font-semibold text-zinc-900 dark:text-zinc-100">Subtotal: EUR {{ number_format(((float) $item['unitPrice']) * ((int) $item['quantity']), 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="space-y-3 border-t border-zinc-200 p-4 dark:border-zinc-700">
                <div class="rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-xs text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800/60 dark:text-zinc-200">
                    Secure checkout powered by Stripe.
                </div>

                <div class="flex justify-end">
                    <button type="button" wire:click="checkout" class="shop-cta-button w-full justify-center">Pay now</button>
                </div>
            </div>
        </div>
    </aside>
@endif
