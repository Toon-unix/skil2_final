<div>
    <div class="mb-4 flex items-center gap-3">
        <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by type, warehouse or description…"
               class="w-full sm:w-80 px-3 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-400" />
        <div wire:loading wire:target="search" class="text-zinc-400">
            <svg class="animate-spin w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
            </svg>
        </div>
        <button wire:click="openCreate"
                class="ml-auto px-4 py-2 bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 rounded-lg text-sm font-medium hover:opacity-90 transition whitespace-nowrap">
            + Add Product
        </button>
    </div>

    <div class="rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
        <div class="overflow-y-auto max-h-[60vh]"
             x-data
             @scroll="if ($el.scrollTop + $el.clientHeight >= $el.scrollHeight - 50) $wire.loadMore()">
            <table class="w-full table-fixed divide-y divide-zinc-200 dark:divide-zinc-700 text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800 sticky top-0 z-10">
                    <tr>
                        <th wire:click="sort('type')"
                            class="px-4 py-3 text-left font-semibold text-zinc-500 dark:text-zinc-400 cursor-pointer hover:text-zinc-800 dark:hover:text-zinc-100 select-none">
                            <div class="flex items-center gap-1">Type @include('livewire.partials.sort-icon', ['column' => 'type'])</div>
                        </th>
                        <th wire:click="sort('price')"
                            class="w-24 px-4 py-3 text-left font-semibold text-zinc-500 dark:text-zinc-400 cursor-pointer hover:text-zinc-800 dark:hover:text-zinc-100 select-none">
                            <div class="flex items-center gap-1">Price @include('livewire.partials.sort-icon', ['column' => 'price'])</div>
                        </th>
                        <th wire:click="sort('warehouse')"
                            class="hidden sm:table-cell w-36 px-4 py-3 text-left font-semibold text-zinc-500 dark:text-zinc-400 cursor-pointer hover:text-zinc-800 dark:hover:text-zinc-100 select-none">
                            <div class="flex items-center gap-1">Warehouse @include('livewire.partials.sort-icon', ['column' => 'warehouse'])</div>
                        </th>
                        <th wire:click="sort('dateBoughtIn')"
                            class="hidden md:table-cell w-28 px-4 py-3 text-left font-semibold text-zinc-500 dark:text-zinc-400 cursor-pointer hover:text-zinc-800 dark:hover:text-zinc-100 select-none">
                            <div class="flex items-center gap-1">Bought In @include('livewire.partials.sort-icon', ['column' => 'dateBoughtIn'])</div>
                        </th>
                        <th wire:click="sort('expiryDate')"
                            class="hidden lg:table-cell w-28 px-4 py-3 text-left font-semibold text-zinc-500 dark:text-zinc-400 cursor-pointer hover:text-zinc-800 dark:hover:text-zinc-100 select-none">
                            <div class="flex items-center gap-1">Expiry @include('livewire.partials.sort-icon', ['column' => 'expiryDate'])</div>
                        </th>
                        <th class="w-20 px-4 py-3 text-right font-semibold text-zinc-500 dark:text-zinc-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800 bg-white dark:bg-zinc-900">
                    @forelse ($products as $product)
                        <tr wire:click="openView({{ $product->productId }})"
                            x-data="{ deleting: false }"
                            x-bind:class="deleting ? 'opacity-0 scale-95' : 'opacity-100 scale-100'"
                            class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-all duration-300 cursor-pointer">
                            <td class="px-4 py-3 font-medium truncate">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->productType?->name ?? 'Product' }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] font-bold text-zinc-500 dark:text-zinc-400">IMG</div>
                                        @endif
                                    </div>
                                    <span class="truncate">{{ $product->productType?->name ?? '—' }}</span>
                                </div>
                                <div class="sm:hidden text-xs text-zinc-400 mt-0.5 truncate">{{ $product->warehouse?->name ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3 truncate">€{{ number_format($product->price, 2) }}</td>
                            <td class="hidden sm:table-cell px-4 py-3 text-zinc-500 dark:text-zinc-400 truncate">{{ $product->warehouse?->name ?? '—' }}</td>
                            <td class="hidden md:table-cell px-4 py-3 text-zinc-500 dark:text-zinc-400 truncate">
                                {{ $product->dateBoughtIn ? \Carbon\Carbon::parse($product->dateBoughtIn)->format('d/m/Y') : '—' }}
                            </td>
                            <td class="hidden lg:table-cell px-4 py-3 text-zinc-500 dark:text-zinc-400 truncate">
                                {{ $product->expiryDate ? \Carbon\Carbon::parse($product->expiryDate)->format('d/m/Y') : '—' }}
                            </td>
                            <td class="px-4 py-3 text-right" wire:click.stop>
                                <div class="flex items-center justify-end gap-1">
                                    <button wire:click="openEdit({{ $product->productId }})" title="Edit"
                                            class="p-1.5 rounded-md text-zinc-400 hover:text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/30 transition">
                                        @include('livewire.partials.icon-edit')
                                    </button>
                                    <button @click="deleting = true; setTimeout(() => $wire.delete({{ $product->productId }}), 300)" title="Delete"
                                            class="p-1.5 rounded-md text-zinc-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                                        @include('livewire.partials.icon-delete')
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-zinc-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($hasMore)
            <div wire:loading.flex wire:target="loadMore"
                 class="items-center justify-center gap-2 py-3 border-t border-zinc-100 dark:border-zinc-800 text-zinc-400 text-sm">
                <svg class="animate-spin w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                </svg>
                Loading more…
            </div>
        @endif
    </div>

    @include('livewire.modals.product-modal')
    @include('livewire.modals.product-view')
</div>
