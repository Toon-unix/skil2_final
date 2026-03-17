<?php

namespace App\Livewire\Admin;

use App\Models\Farm;
use App\Models\User;
use Livewire\Component;

class FarmManage extends Component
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
    public string $image = '';
    public string $userId = '';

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
            Farm::findOrFail($this->viewingId)->delete();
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
        $farm = Farm::findOrFail($id);
        $this->editingId = $id;
        $this->name = $farm->name;
        $this->description = $farm->description ?? '';
        $this->image = $farm->image ?? '';
        $this->userId = (string) $farm->userId;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|string|max:255',
            'userId'      => 'required|exists:users,userId',
        ]);

        $payload = [
            'name'        => $this->name,
            'description' => $this->description ?: null,
            'image'       => $this->image ?: null,
            'userId'      => $this->userId,
        ];

        $this->editingId
            ? Farm::findOrFail($this->editingId)->update($payload)
            : Farm::create($payload);

        $this->closeModal();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Farm::findOrFail($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->name = $this->description = $this->image = $this->userId = '';
        $this->resetValidation();
    }

    public function render()
    {
        $query = Farm::with('user')->where('name', 'like', "%{$this->search}%");

        if ($this->sortBy === 'owner') {
            $query->leftJoin('users', 'farms.userId', '=', 'users.userId')
                  ->orderBy('users.userName', $this->sortDir)
                  ->select('farms.*');
        } else {
            $query->orderBy($this->sortBy, $this->sortDir);
        }

        $total = $query->count();
        $farms = $query->take($this->perPage)->get();
        $viewingFarm = $this->viewingId ? Farm::with('user')->find($this->viewingId) : null;
        $users = User::orderBy('userName')->get();

        return view('livewire.admin.farm-manage', [
            'farms'       => $farms,
            'hasMore'     => $total > $this->perPage,
            'users'       => $users,
            'viewingFarm' => $viewingFarm,
        ])->layout('layouts.app', ['title' => 'Farms']);
    }
}
