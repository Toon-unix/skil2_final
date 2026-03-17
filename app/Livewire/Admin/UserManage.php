<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class UserManage extends Component
{
    public string $search = '';
    public int $perPage = 15;
    public string $sortBy = 'userName';
    public string $sortDir = 'asc';

    public bool $showModal = false;
    public bool $showViewModal = false;
    public ?int $editingId = null;
    public ?int $viewingId = null;

    public string $userName = '';
    public string $userNameTelegram = '';
    public string $email = '';
    public string $phoneNumber = '';
    public bool $isAdmin = false;
    public bool $isFarmer = false;
    public string $password = '';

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
            User::findOrFail($this->viewingId)->delete();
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
        $user = User::findOrFail($id);
        $this->editingId = $id;
        $this->userName = $user->userName;
        $this->userNameTelegram = $user->userNameTelegram ?? '';
        $this->email = $user->email;
        $this->phoneNumber = $user->phoneNumber ?? '';
        $this->isAdmin = (bool) $user->isAdmin;
        $this->isFarmer = (bool) $user->isFarmer;
        $this->password = '';
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'userName'         => 'required|string|max:255',
            'userNameTelegram' => ($this->isFarmer ? 'required' : 'nullable') . '|string|max:255',
            'email'            => 'nullable|email|max:255|unique:users,email' . ($this->editingId ? ",{$this->editingId},userId" : ''),
            'phoneNumber'      => 'nullable|string|max:20',
            'isAdmin'          => 'boolean',
            'isFarmer'         => 'boolean',
            'password'         => $this->editingId || $this->isFarmer ? 'nullable|string|min:8' : 'required|string|min:8',
        ]);

        if ($this->editingId) {
            $update = [
                'userName'         => $this->userName,
                'userNameTelegram' => $this->userNameTelegram ?: null,
                'email'            => $this->email,
                'phoneNumber'      => $this->phoneNumber ?: null,
                'isAdmin'          => $this->isAdmin,
                'isFarmer'         => $this->isFarmer,
            ];
            if ($this->password) $update['password'] = bcrypt($this->password);
            User::findOrFail($this->editingId)->update($update);
        } else {
            $password = $this->isFarmer
                ? ($this->password ?: ($this->userName . $this->userNameTelegram))
                : $this->password;
            User::create([
                'userName'         => $this->userName,
                'userNameTelegram' => $this->userNameTelegram ?: null,
                'email'            => $this->email,
                'phoneNumber'      => $this->phoneNumber ?: null,
                'isAdmin'          => $this->isAdmin,
                'isFarmer'         => $this->isFarmer,
                'password'         => bcrypt($password),
            ]);
        }

        $this->closeModal();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        User::findOrFail($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->userName = $this->userNameTelegram = $this->email = $this->phoneNumber = $this->password = '';
        $this->isAdmin = $this->isFarmer = false;
        $this->resetValidation();
    }

    public function render()
    {
        $query = User::where(function ($q) {
            $q->where('userName', 'like', "%{$this->search}%")
              ->orWhere('email', 'like', "%{$this->search}%");
        })->orderBy($this->sortBy, $this->sortDir);

        $total = $query->count();
        $users = $query->take($this->perPage)->get();
        $viewingUser = $this->viewingId ? User::with('farms')->find($this->viewingId) : null;

        return view('livewire.admin.user-manage', [
            'users'       => $users,
            'hasMore'     => $total > $this->perPage,
            'viewingUser' => $viewingUser,
        ])->layout('layouts.app', ['title' => 'Users']);
    }
}
