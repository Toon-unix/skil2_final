<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\WareHouse;
use Livewire\Component;

class ProductManage extends Component
{
    public string $search = '';
    public int $perPage = 15;
    public string $sortBy = 'created_at';
    public string $sortDir = 'desc';

    public bool $showModal = false;
    public bool $showViewModal = false;
    public ?int $editingId = null;
    public ?int $viewingId = null;

    public string $price = '';
    public string $image = '';
    public string $description = '';
    public string $dateBoughtIn = '';
    public string $expiryDate = '';
    public string $productTypeId = '';
    public string $wareHouseId = '';

    public function updatingSearch(): void { $this->perPage = 15; }

    public function sort(string $column): void
    {
        $this->sortBy === $column
            ? $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc'
            : [$this->sortBy = $column, $this->sortDir = 'asc'];
        $this->perPage = 15;
    }

    public function loadMore(): void { $this->perPage += 15; }

    public function openView(int $id): void
    {
        $this->viewingId = $id;
        $this->showViewModal = true;
    }

    public function closeViewModal(): void
    {
        $this->viewingId = null;
        $this->showViewModal = false;
    }

    public function editFromView(): void
    {
        $id = $this->viewingId;
        $this->closeViewModal();
        $this->openEdit($id);
    }

    public function deleteFromView(): void
    {
        if ($this->viewingId) {
            Product::findOrFail($this->viewingId)->delete();
            $this->closeViewModal();
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $product = Product::findOrFail($id);
        $this->editingId = $id;
        $this->price = (string) $product->price;
        $this->image = (string) ($product->image ?? '');
        $this->description = $product->description ?? '';
        $this->dateBoughtIn = $product->dateBoughtIn ? date('Y-m-d\TH:i', strtotime($product->dateBoughtIn)) : '';
        $this->expiryDate = $product->expiryDate ?? '';
        $this->productTypeId = (string) $product->productTypeId;
        $this->wareHouseId = (string) $product->wareHouseId;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'price'         => 'required|numeric|min:0',
            'image'         => 'nullable|string|max:2048',
            'description'   => 'nullable|string',
            'dateBoughtIn'  => 'nullable|date',
            'expiryDate'    => 'nullable|date',
            'productTypeId' => 'required|exists:product_types,productTypeId',
            'wareHouseId'   => 'required|exists:warehouses,wareHouseId',
        ]);

        $payload = [
            'price'         => $this->price,
            'image'         => $this->image ?: null,
            'description'   => $this->description ?: null,
            'dateBoughtIn'  => $this->dateBoughtIn ?: null,
            'expiryDate'    => $this->expiryDate ?: null,
            'productTypeId' => $this->productTypeId,
            'wareHouseId'   => $this->wareHouseId,
        ];

        $this->editingId
            ? Product::findOrFail($this->editingId)->update($payload)
            : Product::create($payload);

        $this->closeModal();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Product::findOrFail($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->price = $this->image = $this->description = $this->dateBoughtIn = $this->expiryDate = $this->productTypeId = $this->wareHouseId = '';
        $this->resetValidation();
    }

    public function render()
    {
        $search = $this->search;

        $query = Product::with(['productType', 'warehouse'])
            ->where(function ($q) use ($search) {
                $q->whereHas('productType', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('warehouse', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhere('products.description', 'like', "%{$search}%");
            });

        if ($this->sortBy === 'type') {
            $query->leftJoin('product_types', 'products.productTypeId', '=', 'product_types.productTypeId')
                  ->orderBy('product_types.name', $this->sortDir)->select('products.*');
        } elseif ($this->sortBy === 'warehouse') {
            $query->leftJoin('warehouses', 'products.wareHouseId', '=', 'warehouses.wareHouseId')
                  ->orderBy('warehouses.name', $this->sortDir)->select('products.*');
        } else {
            $query->orderBy($this->sortBy, $this->sortDir);
        }

        $total = $query->count();
        $products = $query->take($this->perPage)->get();
        $viewingProduct = $this->viewingId ? Product::with(['productType', 'warehouse'])->find($this->viewingId) : null;

        return view('livewire.admin.product-manage', [
            'products'       => $products,
            'hasMore'        => $total > $this->perPage,
            'productTypes'   => ProductType::orderBy('name')->get(),
            'warehouses'     => WareHouse::orderBy('name')->get(),
            'viewingProduct' => $viewingProduct,
        ])->layout('layouts.app', ['title' => 'Products']);
    }
}
