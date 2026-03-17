<div class="space-y-5">
    <div class="flex flex-wrap items-end gap-3">
        <div class="w-full sm:w-80">
            <label class="mb-1 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Warehouse</label>
            <select wire:model.live="selectedWarehouseId" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                <option value="">All warehouses</option>
                @foreach ($warehouses as $warehouse)
                    <option value="{{ $warehouse->wareHouseId }}">{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="w-full sm:w-80">
            <label class="mb-1 block text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Search</label>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Buyer, product type, warehouse..."
                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100"
            />
        </div>
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Orders</div>
            <div class="mt-1 text-2xl font-black text-zinc-950 dark:text-white">{{ number_format($orderCount) }}</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">Revenue</div>
            <div class="mt-1 text-2xl font-black text-zinc-950 dark:text-white">EUR {{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr class="text-left text-xs font-semibold uppercase tracking-widest text-zinc-500 dark:text-zinc-400">
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Buyer</th>
                        <th class="px-4 py-3">Warehouse</th>
                        <th class="px-4 py-3">Product Type</th>
                        <th class="px-4 py-3 text-right">Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 bg-white dark:divide-zinc-800 dark:bg-zinc-900">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                                {{ optional($order->created_at)->format('d-m-Y H:i') ?? $order->purchaseDate }}
                            </td>
                            <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $order->buyerName }}</td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">{{ $order->warehouseName }}</td>
                            <td class="px-4 py-3 text-zinc-700 dark:text-zinc-300">{{ $order->productTypeName }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-zinc-900 dark:text-zinc-100">EUR {{ number_format((float) $order->unitPrice, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-zinc-500 dark:text-zinc-400">No orders found for this warehouse filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="border-t border-zinc-100 bg-white px-4 py-3 dark:border-zinc-800 dark:bg-zinc-900">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
