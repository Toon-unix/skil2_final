<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\UserProduct;
use App\Models\Warehouse;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $totalRevenue = UserProduct::where('isPurchase', true)
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->sum('products.price');

        $totalSales = UserProduct::where('isPurchase', true)->count();

        $availableStock = UserProduct::where('isPurchase', false)
            ->whereNull('purchaseDate')
            ->count();

        $warehouseCount = Warehouse::count();

        $adminCount  = User::where('isAdmin', true)->count();
        $farmerCount = User::where('isFarmer', true)->where('isAdmin', false)->count();
        $clientCount = User::where('isAdmin', false)->where('isFarmer', false)->count();

        // Revenue + units sold per day for last 30 days
        $revenueByDay = UserProduct::where('isPurchase', true)
            ->where('user_products.purchaseDate', '>=', now()->subDays(29)->toDateString())
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->selectRaw('DATE(user_products.purchaseDate) as date, COUNT(*) as units, ROUND(SUM(products.price), 2) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $revenueLabels = [];
        $revenueData   = [];
        $unitData      = [];
        for ($i = 29; $i >= 0; $i--) {
            $date            = now()->subDays($i)->toDateString();
            $revenueLabels[] = now()->subDays($i)->format('d M');
            $revenueData[]   = (float) ($revenueByDay->get($date)?->revenue ?? 0);
            $unitData[]      = (int)   ($revenueByDay->get($date)?->units   ?? 0);
        }

        // Sales count by product type
        $salesByType = UserProduct::where('isPurchase', true)
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->join('product_types', 'products.productTypeId', '=', 'product_types.productTypeId')
            ->selectRaw('product_types.name as name, COUNT(*) as count')
            ->groupBy('product_types.name')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        // Available stock per warehouse
        $stockByWarehouse = UserProduct::where('isPurchase', false)
            ->whereNull('user_products.purchaseDate')
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->join('warehouses', 'products.wareHouseId', '=', 'warehouses.wareHouseId')
            ->selectRaw('warehouses.name as name, COUNT(*) as stock')
            ->groupBy('warehouses.name')
            ->orderByDesc('stock')
            ->get();

        // Most recent 8 sales
        $recentSales = UserProduct::where('isPurchase', true)
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->join('product_types', 'products.productTypeId', '=', 'product_types.productTypeId')
            ->join('users', 'user_products.userId', '=', 'users.userId')
            ->select(
                'user_products.userProductId',
                'users.userName',
                'product_types.name as productType',
                'user_products.purchaseDate',
                'products.price',
            )
            ->orderByDesc('user_products.purchaseDate')
            ->orderByDesc('user_products.userProductId')
            ->limit(8)
            ->get();

        return view('livewire.admin.dashboard', compact(
            'totalRevenue', 'totalSales', 'availableStock', 'warehouseCount',
            'adminCount', 'farmerCount', 'clientCount',
            'revenueLabels', 'revenueData', 'unitData',
            'salesByType', 'stockByWarehouse', 'recentSales',
        ));
    }
}
