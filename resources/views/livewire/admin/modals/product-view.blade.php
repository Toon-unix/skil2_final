@if ($showViewModal && $viewingProduct)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeViewModal"></div>

        <div class="relative w-full max-w-sm bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-zinc-200 dark:border-zinc-700">

            <div class="flex items-center justify-between px-6 py-4 border-b border-zinc-200 dark:border-zinc-700">
                <h2 class="text-base font-semibold">Product Details</h2>
                <button wire:click="closeViewModal" class="text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z"/>
                    </svg>
                </button>
            </div>

            <div class="px-6 py-5 space-y-3 text-sm">
                <div class="flex justify-center pb-2">
                    <div class="h-28 w-28 overflow-hidden rounded-xl bg-zinc-100 dark:bg-zinc-800">
                        @if ($viewingProduct->image_url)
                            <img src="{{ $viewingProduct->image_url }}" alt="{{ $viewingProduct->productType?->name ?? 'Product' }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-xs font-bold text-zinc-500 dark:text-zinc-400">No image</div>
                        @endif
                    </div>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-zinc-400 dark:text-zinc-500 shrink-0">Type</span>
                    <span class="font-medium text-right">{{ $viewingProduct->productType?->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-400 dark:text-zinc-500 shrink-0">Price</span>
                    <span class="font-medium">€{{ number_format($viewingProduct->price, 2) }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-400 dark:text-zinc-500 shrink-0">Warehouse</span>
                    <span class="text-right">{{ $viewingProduct->warehouse?->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-400 dark:text-zinc-500 shrink-0">Bought In</span>
                    <span>{{ $viewingProduct->dateBoughtIn ? \Carbon\Carbon::parse($viewingProduct->dateBoughtIn)->format('d/m/Y H:i') : '—' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-zinc-400 dark:text-zinc-500 shrink-0">Expiry</span>
                    <span>{{ $viewingProduct->expiryDate ? \Carbon\Carbon::parse($viewingProduct->expiryDate)->format('d/m/Y') : '—' }}</span>
                </div>
                @if ($viewingProduct->description)
                    <div class="flex flex-col gap-1">
                        <span class="text-zinc-400 dark:text-zinc-500">Description</span>
                        <span class="text-zinc-700 dark:text-zinc-300">{{ $viewingProduct->description }}</span>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-between gap-3 px-6 py-4 border-t border-zinc-200 dark:border-zinc-700">
                <button wire:click="deleteFromView"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    Delete
                </button>
                <button wire:click="editFromView"
                        class="px-4 py-2 rounded-lg text-sm font-medium bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 hover:opacity-90 transition">
                    Edit
                </button>
            </div>
        </div>
    </div>
@endif
