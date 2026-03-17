<?php

namespace App\Livewire\Admin;

use App\Models\WareHouse;
use Livewire\Component;

class WarehouseManage extends Component
{
    public string $search = '';
    public int $perPage = 15;
    public string $sortBy = 'name';
    public string $sortDir = 'asc';

    public bool $showModal = false;
    public bool $showViewModal = false;
    public ?int $editingId = null;
    public ?int $viewingId = null;

    public string $name = '';
    public string $description = '';
    public string $location = '';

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
            WareHouse::findOrFail($this->viewingId)->delete();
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
        $warehouse = WareHouse::findOrFail($id);
        $this->editingId = $id;
        $this->name = $warehouse->name;
        $this->description = $warehouse->description ?? '';
        $this->location = $warehouse->location ?? '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'location'    => 'nullable|string|max:255',
        ]);

        $payload = [
            'name'        => $this->name,
            'description' => $this->description ?: null,
            'location'    => $this->location ?: null,
        ];

        $this->editingId
            ? WareHouse::findOrFail($this->editingId)->update($payload)
            : WareHouse::create($payload);

        $this->closeModal();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        WareHouse::findOrFail($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = $this->description = $this->location = '';
        $this->resetValidation();
    }

    public function render()
    {
        $query = WareHouse::where(function ($q) {
            $q->where('name', 'like', "%{$this->search}%")
              ->orWhere('location', 'like', "%{$this->search}%");
        })->orderBy($this->sortBy, $this->sortDir);

        $total = $query->count();
        $warehouses = $query->take($this->perPage)->get();
        $viewingWarehouse = $this->viewingId ? WareHouse::with('products.productType')->find($this->viewingId) : null;

        return view('livewire.admin.warehouse-manage', [
            'warehouses'       => $warehouses,
            'hasMore'          => $total > $this->perPage,
            'viewingWarehouse' => $viewingWarehouse,
        ])->layout('layouts.app', ['title' => 'Warehouses']);
    }
}
