<?php

namespace App\Livewire\Admin;

use App\Models\UserProduct;
use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseOrders extends Component
{
    use WithPagination;

    public ?int $selectedWarehouseId = null;
    public string $search = '';

    public function updatingSelectedWarehouseId(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $warehouses = Warehouse::query()
            ->orderBy('name')
            ->get(['wareHouseId', 'name']);

        $baseQuery = UserProduct::query()
            ->where('user_products.isPurchase', true)
            ->join('products', 'user_products.productId', '=', 'products.productId')
            ->join('product_types', 'products.productTypeId', '=', 'product_types.productTypeId')
            ->join('users as buyers', 'user_products.userId', '=', 'buyers.userId')
            ->join('warehouses', 'products.wareHouseId', '=', 'warehouses.wareHouseId')
            ->when($this->selectedWarehouseId, function ($query) {
                $query->where('products.wareHouseId', $this->selectedWarehouseId);
            })
            ->when($this->search !== '', function ($query) {
                $term = '%'.$this->search.'%';

                $query->where(function ($inner) use ($term) {
                    $inner->where('buyers.userName', 'like', $term)
                        ->orWhere('product_types.name', 'like', $term)
                        ->orWhere('warehouses.name', 'like', $term);
                });
            });

        $orders = (clone $baseQuery)
            ->select(
                'user_products.userProductId',
                'user_products.purchaseDate',
                'user_products.created_at',
                'buyers.userName as buyerName',
                'product_types.name as productTypeName',
                'warehouses.name as warehouseName',
                'products.price as unitPrice',
            )
            ->orderByDesc('user_products.created_at')
            ->orderByDesc('user_products.userProductId')
            ->paginate(20);

        $stats = (clone $baseQuery)
            ->selectRaw('COUNT(*) as orderCount, ROUND(COALESCE(SUM(products.price), 0), 2) as totalRevenue')
            ->first();

        return view('livewire.admin.warehouse-orders', [
            'warehouses' => $warehouses,
            'orders' => $orders,
            'orderCount' => (int) ($stats->orderCount ?? 0),
            'totalRevenue' => (float) ($stats->totalRevenue ?? 0),
        ])->layout('layouts.app', ['title' => 'Warehouse Orders']);
    }
}
