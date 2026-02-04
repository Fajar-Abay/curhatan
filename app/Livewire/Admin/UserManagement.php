<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterRole = '';
    public $filterType = '';
    public $filterApproval = '';
    
    public $showModal = false;
    public $editMode = false;
    public $userId;
    
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $role = 'users';
    public $type = 'anonim';
    public $is_approved = true;

    protected $queryString = ['search', 'filterRole', 'filterType', 'filterApproval'];

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'role' => 'required|in:admin,users',
            'type' => 'required|in:guru,anonim',
            'is_approved' => 'boolean',
        ];

        if (!$this->editMode) {
            $rules['password'] = 'required|min:8|confirmed';
        } elseif ($this->password) {
            $rules['password'] = 'min:8|confirmed';
        }

        return $rules;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterRole()
    {
        $this->resetPage();
    }

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterApproval()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $this->resetForm();
        $user = User::findOrFail($id);
        
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->type = $user->type;
        $this->is_approved = $user->is_approved;
        
        $this->editMode = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->role = 'users';
        $this->type = 'anonim';
        $this->is_approved = true;
        $this->resetErrorBag();
    }

    public function save()
    {
        $this->validate();

        try {
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'type' => $this->type,
                'is_approved' => $this->is_approved,
            ];

            if ($this->editMode) {
                $user = User::findOrFail($this->userId);
                
                if ($this->password) {
                    $data['password'] = Hash::make($this->password);
                }
                
                // Track approval
                if (!$user->is_approved && $this->is_approved) {
                    $data['approved_at'] = now();
                    $data['approved_by'] = auth()->id();
                }
                
                $user->update($data);
                session()->flash('message', 'User berhasil diupdate!');
            } else {
                $data['password'] = Hash::make($this->password);
                
                if ($this->is_approved) {
                    $data['approved_at'] = now();
                    $data['approved_by'] = auth()->id();
                }
                
                User::create($data);
                session()->flash('message', 'User berhasil ditambahkan!');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent deleting own account
            if ($user->id === auth()->id()) {
                session()->flash('error', 'Anda tidak dapat menghapus akun sendiri!');
                return;
            }
            
            $user->delete();
            session()->flash('message', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function approveUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update([
                'is_approved' => true,
                'approved_at' => now(),
                'approved_by' => auth()->id(),
            ]);
            
            session()->flash('message', 'User berhasil disetujui!');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function rejectUser($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->update([
                'is_approved' => false,
                'approved_at' => null,
                'approved_by' => null,
            ]);
            
            session()->flash('message', 'User berhasil ditolak!');
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $query = User::query();

        // Search
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        // Filter by role
        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }

        // Filter by type
        if ($this->filterType) {
            $query->where('type', $this->filterType);
        }

        // Filter by approval status
        if ($this->filterApproval !== '') {
            $query->where('is_approved', $this->filterApproval);
        }

        $users = $query->latest()->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ])->layout('components.layouts.chat-layout');
    }
}
