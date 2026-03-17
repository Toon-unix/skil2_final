<div class="space-y-6">

    {{-- ── Header ─────────────────────────────────────────────────── --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-black tracking-tight text-zinc-950 dark:text-white">Admin Dashboard</h2>
            <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">{{ now()->format('l, d F Y') }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-400">
            <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
            Live data
        </span>
    </div>

    {{-- ── KPI cards ───────────────────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Revenue --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">Total Revenue</p>
                    <p class="mt-1 text-3xl font-black text-zinc-950 dark:text-white">€ {{ number_format($totalRevenue, 2) }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-900/50 dark:text-emerald-400">
                    <flux:icon.banknotes class="h-5 w-5" />
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">All-time gross from completed sales</p>
        </div>

        {{-- Sales --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">Units Sold</p>
                    <p class="mt-1 text-3xl font-black text-zinc-950 dark:text-white">{{ number_format($totalSales) }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-400">
                    <flux:icon.shopping-bag class="h-5 w-5" />
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Total product units purchased</p>
        </div>

        {{-- Stock --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">Available Stock</p>
                    <p class="mt-1 text-3xl font-black text-zinc-950 dark:text-white">{{ number_format($availableStock) }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 dark:bg-amber-900/50 dark:text-amber-400">
                    <flux:icon.archive-box class="h-5 w-5" />
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Units available for purchase now</p>
        </div>

        {{-- Warehouses --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500">Warehouses</p>
                    <p class="mt-1 text-3xl font-black text-zinc-950 dark:text-white">{{ $warehouseCount }}</p>
                </div>
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-900/50 dark:text-violet-400">
                    <flux:icon.building-office class="h-5 w-5" />
                </div>
            </div>
            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">Active storage locations</p>
        </div>
    </div>

    {{-- ── User breakdown mini-row ─────────────────────────────────── --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-5 py-3 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-100 text-rose-600 dark:bg-rose-900/50 dark:text-rose-400">
                <flux:icon.shield-check class="h-4 w-4" />
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Admins</p>
                <p class="text-xl font-black text-zinc-900 dark:text-white">{{ $adminCount }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-5 py-3 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400">
                <flux:icon.user-circle class="h-4 w-4" />
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Farmers</p>
                <p class="text-xl font-black text-zinc-900 dark:text-white">{{ $farmerCount }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white px-5 py-3 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-100 text-sky-600 dark:bg-sky-900/50 dark:text-sky-400">
                <flux:icon.users class="h-4 w-4" />
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-zinc-400">Clients</p>
                <p class="text-xl font-black text-zinc-900 dark:text-white">{{ $clientCount }}</p>
            </div>
        </div>
    </div>

    {{-- ── Revenue trend chart (full width) ───────────────────────── --}}
    <div x-data="{ showRevenueChart: true }" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-zinc-950 dark:text-white">Revenue Trend</h3>
                <p class="text-xs text-zinc-400 dark:text-zinc-500">Last 30 days · EUR</p>
            </div>
            <button
                type="button"
                x-show="showRevenueChart"
                x-on:click="showRevenueChart = false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-500 hover:text-zinc-900 dark:border-zinc-600 dark:text-zinc-300 dark:hover:text-zinc-100"
                aria-label="Close revenue chart"
            >
                <flux:icon.x-mark class="h-5 w-5" />
            </button>
            <button
                type="button"
                x-show="!showRevenueChart"
                x-on:click="showRevenueChart = true"
                class="inline-flex items-center gap-2 rounded-full border border-zinc-300 px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:border-zinc-500 hover:text-zinc-900 dark:border-zinc-600 dark:text-zinc-200 dark:hover:text-white"
            >
                Show chart
            </button>
        </div>
        <div x-show="showRevenueChart" class="h-64" x-transition>
            <canvas id="fp-revenue-chart"></canvas>
        </div>
        <div x-show="!showRevenueChart" x-transition class="rounded-xl border border-dashed border-zinc-300 p-6 text-center text-sm text-zinc-500 dark:border-zinc-600 dark:text-zinc-400">
            Revenue chart hidden.
        </div>
    </div>

    {{-- ── Middle row: product-type doughnut + warehouse bar ──────── --}}
    <div class="grid gap-4 lg:grid-cols-2">

        {{-- Doughnut: sales by product type --}}
        <div x-data="{ showTypeChart: true }" class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="mb-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-zinc-950 dark:text-white">Sales by Product Type</h3>
                        <p class="text-xs text-zinc-400 dark:text-zinc-500">Units sold per category</p>
                    </div>
                    <button
                        type="button"
                        x-show="showTypeChart"
                        x-on:click="showTypeChart = false"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-zinc-300 text-zinc-600 transition hover:border-zinc-500 hover:text-zinc-900 dark:border-zinc-600 dark:text-zinc-300 dark:hover:text-zinc-100"
                        aria-label="Close product type chart"
                    >
                        <flux:icon.x-mark class="h-5 w-5" />
                    </button>
                    <button
                        type="button"
                        x-show="!showTypeChart"
                        x-on:click="showTypeChart = true"
                        class="inline-flex items-center gap-2 rounded-full border border-zinc-300 px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:border-zinc-500 hover:text-zinc-900 dark:border-zinc-600 dark:text-zinc-200 dark:hover:text-white"
                    >
                        Show chart
                    </button>
                </div>
            </div>
            @if ($salesByType->isEmpty())
                <div class="flex h-48 items-center justify-center text-sm text-zinc-400">No sales yet</div>
            @else
                <div x-show="showTypeChart" x-transition class="flex items-center gap-4">
                    <div class="h-56 w-56 shrink-0">
                        <canvas id="fp-type-chart"></canvas>
                    </div>
                    <ul class="flex-1 space-y-2 text-sm">
                        @foreach ($salesByType as $row)
                            <li class="flex items-center justify-between gap-2">
                                <span class="truncate text-zinc-700 dark:text-zinc-300">{{ $row->name }}</span>
                                <span class="font-semibold text-zinc-950 dark:text-white">{{ $row->count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div x-show="!showTypeChart" x-transition class="rounded-xl border border-dashed border-zinc-300 p-6 text-center text-sm text-zinc-500 dark:border-zinc-600 dark:text-zinc-400">
                    Product type chart hidden.
                </div>
            @endif
        </div>

        {{-- Performance insights --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
            <div class="mb-4">
                <h3 class="font-bold text-zinc-950 dark:text-white">Performance Insights</h3>
                <p class="text-xs text-zinc-400 dark:text-zinc-500">Quick business health indicators</p>
            </div>
            <div class="space-y-3">
                <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900/40">
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Average order value</div>
                    <div class="mt-1 text-2xl font-black text-zinc-950 dark:text-white">
                        € {{ number_format($totalSales > 0 ? ($totalRevenue / $totalSales) : 0, 2) }}
                    </div>
                </div>

                <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900/40">
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">Sell-through rate</div>
                    <div class="mt-1 text-2xl font-black text-zinc-950 dark:text-white">
                        {{ number_format(($totalSales + $availableStock) > 0 ? (($totalSales / ($totalSales + $availableStock)) * 100) : 0, 1) }}%
                    </div>
                </div>

                <div class="rounded-xl border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900/40">
                    <div class="text-xs text-zinc-500 dark:text-zinc-400">User mix</div>
                    <div class="mt-1 text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                        {{ $clientCount }} clients • {{ $farmerCount }} farmers • {{ $adminCount }} admins
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent sales table ──────────────────────────────────────── --}}
    <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-800/60">
        <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-700">
            <h3 class="font-bold text-zinc-950 dark:text-white">Recent Sales</h3>
            <p class="text-xs text-zinc-400 dark:text-zinc-500">Last 8 transactions</p>
        </div>
        @if ($recentSales->isEmpty())
            <div class="px-5 py-8 text-center text-sm text-zinc-400">No transactions yet.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-zinc-100 text-left text-xs font-semibold uppercase tracking-widest text-zinc-400 dark:border-zinc-700 dark:text-zinc-500">
                            <th class="px-5 py-3">Buyer</th>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3">Date</th>
                            <th class="px-5 py-3 text-right">Price</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-700/60">
                        @foreach ($recentSales as $sale)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-700/30">
                                <td class="px-5 py-3 font-medium text-zinc-900 dark:text-zinc-100">{{ $sale->userName }}</td>
                                <td class="px-5 py-3 text-zinc-600 dark:text-zinc-300">{{ $sale->productType }}</td>
                                <td class="px-5 py-3 text-zinc-500 dark:text-zinc-400">{{ \Carbon\Carbon::parse($sale->purchaseDate)->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-zinc-900 dark:text-zinc-100">€ {{ number_format((float) $sale->price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>

@script
<script>
    if (typeof window.Chart === 'undefined') {
        console.warn('Chart.js is not loaded.');
        return;
    }

    const Chart = window.Chart;

    const isDark = () => document.documentElement.classList.contains('dark');
    const textColor   = () => isDark() ? '#a1a1aa' : '#71717a';
    const gridColor   = () => isDark() ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';

    const PALETTE = [
        '#16a34a','#2563eb','#d97706','#7c3aed',
        '#db2777','#0891b2','#ea580c','#65a30d',
    ];

    Chart.defaults.font.family = "'Instrument Sans', ui-sans-serif, system-ui, sans-serif";

    // ── Revenue line chart ──────────────────────────────────────
    const revenueEl = document.getElementById('fp-revenue-chart');
    if (revenueEl) {
        new Chart(revenueEl, {
            type: 'line',
            data: {
                labels: @json($revenueLabels),
                datasets: [
                    {
                        label: 'Revenue (€)',
                        data: @json($revenueData),
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.10)',
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'yRevenue',
                    },
                    {
                        label: 'Units sold',
                        data: @json($unitData),
                        borderColor: '#2563eb',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        pointRadius: 2,
                        pointHoverRadius: 4,
                        tension: 0.4,
                        borderDash: [5, 4],
                        yAxisID: 'yUnits',
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        labels: { color: textColor(), boxWidth: 12, padding: 16 },
                    },
                    tooltip: { callbacks: {
                        label: (ctx) => ctx.dataset.label.includes('€')
                            ? ` € ${ctx.parsed.y.toFixed(2)}`
                            : ` ${ctx.parsed.y} units`,
                    }},
                },
                scales: {
                    x: { ticks: { color: textColor(), maxTicksLimit: 10 }, grid: { color: gridColor() } },
                    yRevenue: {
                        position: 'left',
                        ticks: { color: '#16a34a', callback: v => '€' + v.toFixed(0) },
                        grid: { color: gridColor() },
                    },
                    yUnits: {
                        position: 'right',
                        ticks: { color: '#2563eb', stepSize: 1 },
                        grid: { drawOnChartArea: false },
                    },
                },
            },
        });
    }

    // ── Product type doughnut ───────────────────────────────────
    const typeEl = document.getElementById('fp-type-chart');
    if (typeEl) {
        const typeData = @json($salesByType->pluck('count')->values());
        const typeLabels = @json($salesByType->pluck('name')->values());
        new Chart(typeEl, {
            type: 'doughnut',
            data: {
                labels: typeLabels,
                datasets: [{
                    data: typeData,
                    backgroundColor: PALETTE.slice(0, typeLabels.length),
                    borderWidth: 3,
                    borderColor: isDark() ? '#1f1f1f' : '#ffffff',
                    hoverOffset: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.parsed} units` }},
                },
            },
        });
    }

</script>
@endscript
