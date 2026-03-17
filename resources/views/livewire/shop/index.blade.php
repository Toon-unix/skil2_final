<section class="w-full space-y-6">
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

    <div class="grid gap-4 md:grid-cols-2">
        <flux:select wire:model.live="selectedWarehouseId" label="Warehouse">
            <option value="">Kies een warehouse</option>
            @foreach ($this->warehouses as $warehouse)
                <option value="{{ $warehouse->wareHouseId }}">{{ $warehouse->name }}</option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="selectedProductId" label="Product" :disabled="! $selectedWarehouseId">
            <option value="">Kies een product</option>
            @foreach ($this->products as $product)
                <option value="{{ $product->productId }}">
                    {{ $product->productType?->name ?? 'Onbekend type' }} - EUR {{ number_format($product->price, 2) }}
                </option>
            @endforeach
        </flux:select>
    </div>

    @if ($selectedProductId)
        <div class="space-y-3 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
            <flux:heading size="lg">Farmers voor geselecteerd product</flux:heading>

            @if ($this->farmerOffers->isEmpty())
                <flux:text>Geen farmers met beschikbare stock voor dit product.</flux:text>
            @else
                <div class="space-y-3">
                    @foreach ($this->farmerOffers as $offer)
                        <div class="grid gap-3 rounded-lg border border-zinc-200 p-3 md:grid-cols-5 md:items-end dark:border-zinc-700">
                            <div>
                                <flux:text class="font-semibold">{{ $offer['farmerName'] }}</flux:text>
                                <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">
                                    {{ $offer['farmName'] ?? 'Geen farm naam' }}
                                </flux:text>
                            </div>

                            <div>
                                <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">Beschikbaar</flux:text>
                                <flux:text class="font-semibold">{{ $offer['availableStock'] }}</flux:text>
                            </div>

                            <div>
                                <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">Eerste levering</flux:text>
                                <flux:text class="font-semibold">
                                    {{ $offer['earliestArrival'] ? \Illuminate\Support\Carbon::parse($offer['earliestArrival'])->format('d-m-Y H:i') : 'Onbekend' }}
                                </flux:text>
                            </div>

                            <div>
                                <flux:input
                                    type="number"
                                    min="1"
                                    max="{{ $offer['availableStock'] }}"
                                    wire:model.defer="quantities.{{ $offer['farmerId'] }}"
                                    label="Aantal"
                                />
                            </div>

                            <flux:button variant="primary" wire:click="addToCart({{ $offer['farmerId'] }})">
                                Voeg toe
                            </flux:button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div class="space-y-3 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
        <div class="flex items-center justify-between">
            <flux:heading size="lg">Winkelmandje</flux:heading>
            <flux:text class="font-semibold">Totaal: EUR {{ number_format($this->cartTotal(), 2) }}</flux:text>
        </div>

        @if (empty($cart))
            <flux:text>Je winkelmandje is leeg.</flux:text>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                    <tr class="border-b border-zinc-200 text-left dark:border-zinc-700">
                        <th class="py-2 pr-3">Product</th>
                        <th class="py-2 pr-3">Farmer</th>
                        <th class="py-2 pr-3">Prijs</th>
                        <th class="py-2 pr-3">Aantal</th>
                        <th class="py-2 pr-3">Subtotaal</th>
                        <th class="py-2">Actie</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($cart as $key => $item)
                        <tr class="border-b border-zinc-100 dark:border-zinc-800">
                            <td class="py-2 pr-3">
                                <div class="font-medium">{{ $item['productType'] ?? 'Onbekend product' }}</div>
                                <div class="text-zinc-500 dark:text-zinc-400">{{ $item['productDescription'] ?? '' }}</div>
                            </td>
                            <td class="py-2 pr-3">{{ $item['farmerName'] }}</td>
                            <td class="py-2 pr-3">EUR {{ number_format((float) $item['unitPrice'], 2) }}</td>
                            <td class="py-2 pr-3">{{ $item['quantity'] }}</td>
                            <td class="py-2 pr-3">EUR {{ number_format(((float) $item['unitPrice']) * ((int) $item['quantity']), 2) }}</td>
                            <td class="py-2">
                                <flux:button variant="ghost" wire:click="removeFromCart('{{ $key }}')">Verwijder</flux:button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <flux:button variant="primary" wire:click="checkout">Afrekenen</flux:button>
            </div>
        @endif
    </div>
</section>
